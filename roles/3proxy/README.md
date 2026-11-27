# 3proxy role

## How the install task selects a GitHub package

The `3proxy_install` tag installs the `.deb` for the target host's architecture from the latest official 3proxy GitHub release. The `vars:` in the [install block](tasks/main.yml) select a download URL; the `apt` task downloads and installs the package.

### Translate the Debian architecture

The role runs `dpkg --print-architecture` on the target host and registers its output as `proxy_arch.stdout`. `proxy_deb_architectures` maps that Debian architecture name to the suffix used in the GitHub release filenames:

| Debian architecture | `proxy_deb_suffix` | Filename ends with |
| --- | --- | --- |
| `amd64` | `x86_64` | `.x86_64.deb` |
| `arm64` | `arm64` | `.arm64.deb` |
| `armhf` | `arm` | `.arm.deb` |

For example, `proxy_deb_architectures[proxy_arch.stdout]` looks up `amd64` on `newmail` and returns `x86_64`. If the architecture has no mapping, `mandatory(...)` fails with a message telling the caller to supply `threeproxy_deb`.

### Find the matching release asset

The `uri` task queries `https://api.github.com/repos/3proxy/3proxy/releases/latest` and registers the response as `proxy_release`. `proxy_release.json.assets` is the list of files attached to that release. The filters process it from left to right:

1. `selectattr('name', 'search', ...)` keeps only assets whose filenames match the regular expression. `~` joins strings, so for `amd64` the expression is `\.x86_64\.deb$`. Each `\.` means a literal dot, and `$` anchors the match at the end of the filename. It matches `3proxy-1.0.4.x86_64.deb`, but not an ARM package or a checksum file.
2. `map(attribute='browser_download_url')` extracts the public download URL from each matching asset.
3. `first` takes the first URL. If no asset matched, the value is undefined and `mandatory(...)` reports that the release has no matching `.deb`.

For example, release `1.0.4` on an `amd64` host yields `https://github.com/3proxy/3proxy/releases/download/1.0.4/3proxy-1.0.4.x86_64.deb`.

The YAML `>-` syntax folds the ordinary line breaks into spaces and drops the final newline, so the Jinja expressions can span several lines without changing how the filters work.

### Why the variables can reference tasks declared below them

`Install 3proxy from a Debian package` is the name of the enclosing block, not a separate task. Its `vars:` are definitions in scope for the child tasks. Ansible evaluates these expressions when a child task references them, not when it reads the block.

The child tasks run in order: `dpkg --print-architecture` registers `proxy_arch`, the GitHub API task registers `proxy_release`, and then `apt` evaluates `proxy_deb_url` for its `deb` argument. Both inputs are available by that point.

If `threeproxy_deb` is supplied, the role skips both discovery tasks. The conditional expression for `apt.deb` takes the override without evaluating `proxy_deb_url`. This lets you pin a release URL or pass an existing `.deb` path on the target host.
