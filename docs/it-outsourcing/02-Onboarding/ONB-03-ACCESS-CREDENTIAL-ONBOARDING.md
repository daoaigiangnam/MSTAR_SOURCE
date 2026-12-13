# ONB-03 — Access, Identity & Credential Onboarding

**Owner:** Security Owner / Technical Lead | **Approver:** Customer system owner | **Record:** FRM-007

## Workflow
1. Identify each system, business purpose, requested role, named operator, customer sponsor and access expiry.
2. Request unique named account; prohibit shared personal identity for routine administration.
3. Require MFA and approved secure access path where supported.
4. Store privileged secrets, certificates and recovery material only in approved vault/PAM; never in repository, ticket text, email or spreadsheet.
5. Apply least privilege, just-in-time/time-bound access and customer/tenant isolation.
6. Validate access with a controlled test and record evidence without exposing secret values.
7. Enable logging/session recording where supported and proportionate.
8. Record emergency/break-glass access custodian, approval and post-use review.
9. Schedule periodic entitlement review and access recertification with customer.
10. Update access on role change, contract change, staff departure and exit.

## Controls
- Every credential must have an owner, purpose, system, privilege, approval and lifecycle.
- No secret may be committed to Git.
- Never use customer credentials without authorization.
- Access review frequency is risk-based and contract/policy-aligned.
- Suspected credential exposure triggers security incident response and rotation/revocation.

## Output
Access register metadata, approval records, vault references (not secret values), access test and review schedule.