# Wazuh Deployment – Firewall Preparation

- Project: MSTAR Security Monitoring
- Host: `wazuh`
- Status: SSH allow rule and default UFW policies configured; firewall activation not yet approved/completed.
- Evidence: Terminal screenshot supplied in the deployment conversation on 2026-12-11.

## 1. Commands executed

```bash
ufw allow 22/tcp
ufw default deny incoming
ufw default allow outgoing
ufw show added
```

## 2. Observed output

- UFW reports rules updated for IPv4 and IPv6.
- Default incoming policy changed to `deny`.
- Default outgoing policy changed to `allow`.
- `ufw show added` lists `ufw allow 22/tcp`.

## 3. Current state and safety

The screenshot confirms rule preparation only. It does **not** show that UFW has been enabled. Keep the firewall inactive until the next verification confirms:
- SSH allow rule is present for the management access path.
- Required management source/network is known.
- The operator can reconnect using a second SSH session or console access is available.

Do not run `ufw enable` until the above checks are complete. Enabling a deny-incoming policy without a verified SSH path can lock out remote administration.

## 4. Next verification

Run:

```bash
ufw status numbered
ufw show added
findmnt /
findmnt /var
```

Review the output before enabling UFW. The Wazuh service ports will be added later according to the selected network exposure design; do not open them broadly at this stage.

---
*This record distinguishes configured firewall rules from an enabled firewall. No firewall activation is claimed.*
