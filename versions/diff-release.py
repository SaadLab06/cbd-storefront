#!/usr/bin/env python3
"""
diff-release.py — CRITICAL deploy gate for the CBDOO plugins.

Shows EXACTLY which lines changed in a plugin since its last shipped release.
This is how we enforce the no-collateral-damage rule: the diff IS the change.
If anything outside the intended edit appears here, STOP and fix before shipping.

Usage:
    python versions/diff-release.py cbdoo-pro-b2b
    python versions/diff-release.py cbdoo-fiche-detail
    python versions/diff-release.py            # lists available plugins

It reads the current version from plugin-src/<plugin>/<plugin>.php (the
"Version:" header), then diffs the current source against the highest archived
zip in versions/ whose version is STRICTLY LESS than the current one — i.e. the
previous release, whether or not you've already archived the new zip.
"""
import sys, os, re, zipfile, difflib

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC  = os.path.join(ROOT, "plugin-src")
VERS = os.path.join(ROOT, "versions")


def semver(s):
    """'1.20.0' -> (1, 20, 0) so numeric compare beats lexical."""
    return tuple(int(x) for x in re.findall(r"\d+", s)[:3] or [0])


def list_plugins():
    return sorted(d for d in os.listdir(SRC)
                  if os.path.isfile(os.path.join(SRC, d, d + ".php")))


def current_version(plugin):
    main = os.path.join(SRC, plugin, plugin + ".php")
    with open(main, encoding="utf-8") as f:
        m = re.search(r"Version:\s*([\d.]+)", f.read())
    if not m:
        sys.exit(f"! No 'Version:' header found in {main}")
    return m.group(1)


def previous_zip(plugin, cur):
    """Highest versions/<plugin>-vX.Y.Z.zip strictly below cur."""
    cand = []
    pat = re.compile(re.escape(plugin) + r"-v([\d.]+)\.zip$")
    for f in os.listdir(VERS):
        m = pat.match(f)
        if m and semver(m.group(1)) < semver(cur):
            cand.append((semver(m.group(1)), m.group(1), f))
    if not cand:
        return None, None
    _, ver, fname = max(cand)
    return ver, os.path.join(VERS, fname)


def ignored(rel):
    """Skip non-shippable cruft: any dot-path segment (.omc, .git, .DS_Store...)."""
    return any(seg.startswith(".") for seg in rel.split("/"))


def zip_files(path):
    """{ relative-path-without-top-folder : text } for every file in the zip."""
    out = {}
    with zipfile.ZipFile(path) as z:
        for n in z.namelist():
            if n.endswith("/"):
                continue
            rel = n.split("/", 1)[1] if "/" in n else n  # strip <plugin>/ prefix
            if ignored(rel):
                continue
            out[rel] = z.read(n).decode("utf-8", "replace")
    return out


def src_files(plugin):
    base = os.path.join(SRC, plugin)
    out = {}
    for dp, _, fnames in os.walk(base):
        for fn in fnames:
            full = os.path.join(dp, fn)
            rel = os.path.relpath(full, base).replace(os.sep, "/")
            if ignored(rel):
                continue
            with open(full, encoding="utf-8", errors="replace") as f:
                out[rel] = f.read()
    return out


def main():
    plugins = list_plugins()
    if len(sys.argv) < 2:
        print("Usage: python versions/diff-release.py <plugin>")
        print("Available:", ", ".join(plugins))
        sys.exit(1)

    plugin = sys.argv[1]
    if plugin not in plugins:
        sys.exit(f"! Unknown plugin '{plugin}'. Available: {', '.join(plugins)}")

    cur = current_version(plugin)
    prev_ver, prev_path = previous_zip(plugin, cur)
    if not prev_path:
        print(f"[{plugin}] current v{cur} — no earlier archived release to diff against.")
        print("First release: review the full source manually.")
        return

    old = zip_files(prev_path)
    new = src_files(plugin)

    print(f"=== {plugin}: v{prev_ver} (shipped)  ->  v{cur} (about to ship) ===\n")

    changed = added = removed = 0
    for rel in sorted(set(old) | set(new)):
        a = old.get(rel, "").splitlines(keepends=True)
        b = new.get(rel, "").splitlines(keepends=True)
        if a == b:
            continue
        if rel not in old:
            added += 1
            tag = "  NEW FILE"
        elif rel not in new:
            removed += 1
            tag = "  DELETED FILE"
        else:
            changed += 1
            tag = ""
        print(f"--- {rel}{tag} ---")
        diff = difflib.unified_diff(a, b, fromfile=f"v{prev_ver}/{rel}",
                                    tofile=f"current/{rel}", lineterm="")
        for line in diff:
            print(line.rstrip("\n"))
        print()

    if not (changed or added or removed):
        print("No differences. (Did you forget to bump the version, or archive too early?)")
        return

    print("=" * 60)
    print(f"SUMMARY: {changed} file(s) changed, {added} added, {removed} removed.")
    print("GATE: confirm every hunk above is part of the INTENDED change.")
    print("      Anything unexpected here = STOP and fix before shipping.")


if __name__ == "__main__":
    main()
