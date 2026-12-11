# Wazuh Deployment – Firewall and Storage Verification

- Host: `wazuh`
- Status: Storage mount verification passed; UFW remains inactive; SSH allow rule is present.
- Evidence: Terminal screenshot supplied in the deployment conversation on 2026-12-11.

## 1. Observed results

### UFW

- Status: `inactive`.
- Added rule: `ufw allow 22/tcp`.
- Default policy configuration was previously set to deny incoming and allow outgoing.
- Firewall has **not** been enabled.

### Filesystem mounts

| Mount point | Device | Filesystem | Mount options |
|---|---|---|---|
| `/` | `/dev/sda2` | ext4 | `rw,relatime` |
| `/var` | `/dev/sda5` | ext4 | `rw,relatime` |

This confirms that `/var` is a separate filesystem, consistent with the initial disk layout evidence.

## 2. Assessment

- Separate `/var` mount: confirmed.
- SSH TCP/22 allow rule: confirmed in UFW added rules.
- UFW active state: not enabled; status remains inactive.

## 3. Required action before enabling UFW

Identify the current SSH client address and connection details:

```bash
echo "$SSH_CONNECTION"
```

Review the output and decide whether the SSH rule should be restricted to the management source IP/subnet. Keep console or alternate access available where possible. Only enable UFW after verifying the effective SSH allow rule and the required Wazuh network flows. Do not expose Wazuh agent or dashboard ports broadly without a network design.

## 4. Next step

Capture the SSH connection source and then prepare the final firewall policy. Wazuh installation remains pending.

---
*This document records only the state shown in the supplied screenshot and prior verified command output.*
