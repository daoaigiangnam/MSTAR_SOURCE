# 7. Security and governance

## Objectives
Protect confidentiality, integrity and availability; isolate tenants; apply least privilege; protect credentials/evidence/telemetry; trace operational actions; maintain secure development and recovery capability.

## Identity and access
- RBAC plus tenant/resource scope.
- MFA for privileged accounts.
- Standards-based SSO where needed.
- Separate human, service, connector and agent identities.
- Token expiry/rotation, session revocation and login monitoring.
- Privileged access review and break-glass procedure.
- No shared technician accounts.

## Tenant isolation
- Derive tenant from authenticated context.
- Enforce authorization at route, service and data boundaries.
- Never rely on frontend filtering.
- Validate tenant context in queue workers.
- Tenant-aware cache keys and object storage authorization.
- Test cross-tenant reads/writes, ID enumeration, exports, search, attachments and background jobs.
- Consider dedicated database/storage for high-assurance customers.

## Agent and integration security
- Per-device/per-connector credentials.
- Short-lived enrollment and revocation.
- TLS and replay protection.
- Signed updates.
- Strict job allowlist.
- Secret manager or encrypted secret references.
- Outbound-only connectivity by default.
- No arbitrary command execution.

## Application and data
- Secure coding, peer review and dependency scanning.
- Input validation, output encoding and parameterized DB queries.
- CSRF protection for browser sessions.
- API rate limiting and abuse monitoring.
- Secure file upload/download authorization.
- Encryption in transit and at rest where appropriate.
- Key management, rotation and backup encryption.
- Data classification, retention and secure disposal.
- Container/source vulnerability scanning.

## Auditability
Capture actor, identity type, tenant/scope, action, target, timestamp, request/correlation ID, outcome and material before/after metadata. Redact secrets. Protect logs from unauthorized alteration.

## Security incident lifecycle
Detect → validate → classify → contain → investigate → eradicate → recover → notify as required → lessons learned → corrective action. Record evidence, owner, timestamps, severity, impact and closure criteria.

## ISO/IEC 27001 support
Support ISMS scope/context, risk assessment and treatment, applicable control mapping and Statement of Applicability, policy lifecycle, asset/access management, incident/change management, supplier/continuity records, internal audit, management review and corrective action.

The platform is an ISMS support tool; it does not itself establish conformity or guarantee certification. Control applicability is determined by the organization's scope, obligations and risk assessment.

## Privacy and minimization
Define purpose, lawful/contractual basis, notice, access, retention, export and deletion. Limit endpoint collection to approved IT administration. Separate customer data from operator data and restrict support access.

## Release security gates
Threat model reviewed; tenant isolation tests pass; privileged MFA available; secrets absent from source/logs; dependency/container scans complete; backup restore tested; audit for privileged operations; agent enrollment/revocation tests; signed update verification; file/export authorization tests; incident contacts documented.
