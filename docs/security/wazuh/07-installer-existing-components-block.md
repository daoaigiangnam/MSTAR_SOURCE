# Wazuh Deployment – Installer Blocked by Existing Component Detection

- Host: `wazuh`
- Installer: Wazuh 4.14.11 installation assistant
- Command attempted: `bash ./wazuh-install.sh -a`
- Result: Installer exited before installation because it detected Wazuh Manager, Wazuh Indexer, Wazuh Dashboard, and Filebeat as already installed.
- Important: `-o/--overwrite` was **not** used.

## 1. Observed installer output

```text
25/12/2026 05:23:51 INFO: Starting Wazuh installation assistant. Wazuh version: 4.14.11
25/12/2026 05:23:51 INFO: Verbose logging redirected to /var/log/wazuh-install.log
25/12/2026 05:23:54 ERROR: Wazuh manager already installed.
25/12/2026 05:23:54 ERROR: Wazuh indexer already installed.
25/12/2026 05:23:54 ERROR: Wazuh dashboard already installed.
25/12/2026 05:23:54 ERROR: Filebeat already installed.
25/12/2026 05:23:54 INFO: If you want to overwrite the current installation, run this script adding the option -o/--overwrite. This will erase all the existing configuration and data.
```

## 2. Discrepancy with earlier pre-installation check

The earlier check used `dpkg -l | grep -Ei 'wazuh|opensearch|filebeat'` and found no matching package lines, and service/port checks also returned no matching lines. The installer now detects all four components.

This discrepancy is unresolved. Possible causes include changes made between checks, detection via files/directories or package metadata not matched by the earlier grep, or a different pre-existing state. Do not assume any component is healthy or safe to overwrite.

## 3. Safety decision

Do **not** run `-o`, `-u`, purge packages, delete component directories, or remove data until the existing state has been identified and the owner confirms whether any data must be preserved.

Official Wazuh documentation states that `-o/--overwrite` erases existing configuration and data. See [Wazuh Installation Assistant](https://documentation.wazuh.com/current/user-manual/reference/installation-utilities/installation-assistant.html).

## 4. Read-only diagnostics required

Run and capture:

```bash
echo "===== PACKAGE DATABASE ====="
dpkg-query -W -f='${binary:Package}\t${Version}\t${Status}\n' 'wazuh*' 'filebeat*' 'opensearch*' 2>&1

echo "===== PACKAGE SEARCH ====="
apt list --installed 2>/dev/null | grep -Ei 'wazuh|filebeat|opensearch' || true

echo "===== COMPONENT DIRECTORIES ====="
ls -ld /var/ossec /etc/wazuh-* /var/lib/wazuh-* /usr/share/wazuh-* /etc/filebeat /var/lib/filebeat 2>&1

echo "===== SERVICES ====="
systemctl list-unit-files | grep -Ei 'wazuh|filebeat|opensearch' || true
systemctl --no-pager --full status wazuh-manager wazuh-indexer wazuh-dashboard filebeat 2>&1

echo "===== INSTALLER LOG ====="
grep -Ei 'already installed|error|warning|overwrite' /var/log/wazuh-install.log | tail -80
```

These commands are intended for inspection only. Review output for credentials, tokens, private keys, or other secrets before sharing.

## 5. Next decision

After reviewing package status, directories, services, and installer log, decide whether this is a partial/previous installation to repair, a valid installation to adopt, or a disposable installation that may be removed and rebuilt with explicit approval.

---
*Installation has not succeeded. No destructive cleanup or overwrite has been performed.*
