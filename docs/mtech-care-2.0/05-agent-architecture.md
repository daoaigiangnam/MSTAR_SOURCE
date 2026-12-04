# 5. Endpoint agent architecture

## Purpose
The agent provides governed inventory and posture signals for Windows, macOS and Linux. It is not an unrestricted remote administration backdoor.

Initial functions:
- Secure enrollment and per-device identity.
- Hardware, OS, network and software inventory.
- Heartbeat and agent health.
- Selected security posture signals where OS permissions allow.
- Configurable schedules and change detection.
- Signed updates and revocation.
- Optional typed allowlisted jobs after separate security approval.

## Technology and packaging
Proposed Go shared core, with OS-specific adapters:
- Windows Service and signed installer.
- macOS LaunchDaemon/package, documented privacy permissions and MDM deployment.
- Linux systemd service and distribution-aware packaging.

Validate libraries, OS APIs, architecture support and licensing before adoption.

## Suggested source layout
```text
mtech-agent/
  cmd/agent/
  internal/
    enrollment/ identity/ collector/
    inventory/ scheduler/ policy/
    transport/ updater/ jobrunner/ logging/
  platform/
    windows/ darwin/ linux/
  packaging/
    windows/ macos/ linux/
  docs/ tests/
```

## Inventory categories

| Group | Attributes |
|---|---|
| Device | Device UUID, hostname, serial where available, vendor, model |
| Hardware | CPU, cores, RAM, system board |
| Storage | Disk model/type when detectable, capacity, free space |
| OS | Name, version, build, architecture |
| Network | Interface, MAC, IP, gateway, DNS where approved |
| Software | Product, version, publisher |
| Security posture | Firewall, encryption, endpoint protection state where available |
| Runtime | Agent version, last scan, collection errors, heartbeat |
| User context | Logged-in account only when necessary and approved |

Do not collect passwords, keystrokes, browser history, personal file content or unrelated user data.

## Enrollment
1. Admin creates tenant/site-scoped enrollment policy.
2. Installer receives a short-lived single-use bootstrap token.
3. Agent proves enrollment over TLS.
4. Server validates scope and issues device-specific credential.
5. Credential uses OS-protected storage where possible.
6. Credential can be rotated or revoked.
7. Replacement/re-enrollment requires explicit authorization.

Never embed a long-lived shared secret in downloadable installers. Never trust tenant identity supplied by the agent without validating enrollment credentials.

## Transport and ingestion
- Outbound HTTPS/TLS by default.
- Versioned, bounded payloads.
- Request authentication, timestamp/nonce and replay protection.
- Server validates credential, schema, size, tenant scope and rate.
- Queue before expensive inventory processing.
- Bounded local queue for offline periods.
- No database credentials on endpoints.

## Proposed schedule defaults
| Task | Default |
|---|---:|
| Heartbeat | 5 minutes |
| Hardware inventory | 24 hours |
| Software inventory | 24 hours |
| Security posture | 1 hour |
| Lightweight health | 5 minutes |
| Policy check | 15 minutes |
| Update check | 6 hours |

Schedules are tenant-configurable. Use backoff and jitter; do not run full inventory on every heartbeat.

## Job execution safety
Begin with read-only collection. If remote action is introduced:
- Typed allowlist only; never generic arbitrary shell.
- Tenant feature flag and scoped authorization.
- Human approval for disruptive/privileged actions.
- Signed, expiring job instructions with nonce.
- Timeout, resource and output limits.
- Full requester/approver/target/parameters/result audit.
- Cancellation and emergency revocation.

Remote support should be separately assessed and explicitly consented to.

## Update security
Sign release artifacts; verify before install. Use internal, pilot and broad rollout rings. Publish checksums, signatures and release notes. Provide safe rollback and prevent downgrade to known-vulnerable versions.

## Reliability and tests
Measure enrollment, heartbeat freshness, inventory processing lag, version distribution, update success and collection errors. Test supported OS versions/architectures, sleep/resume, proxy, offline, permission limitations and upgrade/rollback. Redact secrets from diagnostics.
