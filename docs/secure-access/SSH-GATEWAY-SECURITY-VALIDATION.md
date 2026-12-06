# v1.0 – SSH Gateway Security Validation

## Objective

Validate the SSH Gateway's trust boundary before a controlled pilot: the Gateway must connect only to an SSH server whose host key matches an independently provisioned `known_hosts` entry. A successful TCP connection or password authentication is not sufficient evidence of server identity.

This milestone adds automated Go integration tests that perform real SSH handshakes against disposable in-process SSH servers.

## Automated CI coverage

The Gateway test job now runs:

- `go test -race -count=1 -v ./...` – unit tests, cryptographic envelope tests, HMAC request tests, heartbeat/lifecycle tests, and SSH host-key handshake tests.
- `go vet ./...` – Go static analysis.
- Gateway binary compilation.
- Gateway Docker image build.

Host-key tests prove:

| Scenario | Expected result |
|---|---|
| Server presents the pinned public host key for the exact target address | SSH handshake accepted |
| Server presents a different key for an address already pinned | SSH handshake rejected |
| Server is absent from the known_hosts file | SSH handshake rejected |

These tests use disposable in-process SSH servers and generated ephemeral keys. No customer host or credential is used.

## Disposable Linux target – manual end-to-end validation

CI cannot prove the deployed container, reverse proxy, firewall, customer route, browser, or actual Linux SSH daemon work together. Run the following only against a disposable Linux VM in an isolated test network.

### 1. Prepare a test account and target

- Create a dedicated non-privileged Linux account, for example `gateway-e2e`.
- Permit SSH only from the Gateway's egress address.
- Do not use root, production accounts, or customer credentials.
- Record the target IP, SSH port, test window, and responsible operator.

### 2. Pin the SSH host key out of band

On the target, obtain the public host-key fingerprint using a trusted console:

```bash
sudo ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub
```

On the Gateway host, collect the public key line:

```bash
ssh-keyscan -p 22 -t ed25519 <TEST_TARGET_IP> > /tmp/target_known_hosts
ssh-keygen -lf /tmp/target_known_hosts
```

Compare the fingerprint with the value obtained from the trusted target console. Do not trust `ssh-keyscan` output until this independent comparison succeeds. Install the verified file at the configured `SSH_KNOWN_HOSTS_HOST_FILE` path with read-only access to the Gateway container.

### 3. Exercise the terminal path

- Sign in with a non-production user and complete MFA.
- Confirm the user is assigned to the test tenant and target asset.
- Submit an SSH access request and have a different authorized approver approve it.
- Launch the browser terminal and confirm the test account reaches the expected shell.
- Confirm the browser never receives a password, private key, Vault envelope, KEK, or reusable service token.
- Close the browser terminal and confirm the session reaches `terminated`.

### 4. Negative security cases

Record evidence for each case:

1. Replace the pinned host key with a different key; the connection must fail closed.
2. Remove the target entry from `known_hosts`; the connection must fail closed.
3. Change the target's host key while retaining the old pin; the connection must fail closed.
4. Attempt to launch with an expired, reused, or revoked ticket; redemption must be rejected.
5. Request termination from an authorized administrator; the active SSH connection must close after the next heartbeat.
6. Block the Control Plane heartbeat path; the Gateway must close the session after two consecutive heartbeat failures.
7. Connect from a browser Origin not in the exact allowlist; the WebSocket upgrade must be rejected.
8. Attempt access from a user outside the asset's tenant assignment; the Control Plane must deny access before a ticket is issued.

## Evidence record

For every manual test, record:

- UTC date/time and environment.
- Git commit SHA and Gateway image digest.
- Target identifier and verified host-key fingerprint (never record credentials).
- Test operator and reviewer.
- Expected and actual result.
- Sanitized Gateway, Control Plane, and audit-log excerpts.
- Pass/fail and remediation ticket for any failure.

## Release boundary

Passing CI demonstrates automated code-level checks only. It does not certify production readiness.

Do not enable customer production access until the manual Linux end-to-end cases, Gateway network egress allowlist, TLS/WSS reverse-proxy path, administrator termination, tenant isolation, backup/restore, monitoring, and independent security review are evidenced and approved under [Production Readiness Checklist](./PRODUCTION-READINESS-CHECKLIST.md).
