# Wazuh Deployment – SSH Management Source Verification

- Host: `wazuh`
- Server address: `192.168.100.15/24`
- Observed SSH client: `192.168.100.83`
- SSH server port: TCP/22
- UFW state at verification: inactive
- Evidence: Terminal output supplied in the deployment conversation on 2026-12-11.

## 1. Observed SSH connection

The command `echo "$SSH_CONNECTION"` returned:

```text
192.168.100.83 60649 192.168.100.15 22
```

Field interpretation:

| Field | Value |
|---|---|
| Client IP | `192.168.100.83` |
| Client source port | `60649` |
| Server IP | `192.168.100.15` |
| Server port | `22` |

The server interface is configured as `192.168.100.15/24`. The client address is in the same apparent /24 network. The client subnet and whether its address is static or DHCP-assigned have not been independently verified.

## 2. Conservative firewall rule plan

For the next controlled firewall preparation step, use the observed management subnet `192.168.100.0/24` as the provisional SSH source range. This is an operational assumption based on the server's /24 interface and the observed client address; confirm that this subnet is trusted and dedicated/appropriate for management before enabling UFW.

Replace the earlier unrestricted SSH allow rule with a source-restricted rule:

```bash
ufw delete allow 22/tcp
ufw allow from 192.168.100.0/24 to any port 22 proto tcp
ufw status numbered
ufw show added
```

Because UFW is currently inactive, changing its rules does not interrupt the current SSH session. Do not enable UFW until the resulting rules have been reviewed and required Wazuh network flows have been designed.

## 3. Outstanding items

- [ ] Confirm that `192.168.100.0/24` is the trusted management network.
- [ ] Confirm client address assignment (static or DHCP/reservation).
- [ ] Review the source-restricted SSH rule.
- [ ] Define approved Wazuh agent and dashboard access paths.
- [ ] Enable UFW only after rule review and availability of console/alternate access.

---
*The SSH source IP is observed evidence. The management subnet is a provisional policy recommendation, not a verified network ownership fact.*
