# 10. Open decisions, assumptions and risks

This register distinguishes proposals from approved architecture.

## Decisions required

| ID | Topic | Options / question | Proposed starting point |
|---|---|---|---|
| D-001 | Tenant model | One customer per tenant or multiple customer orgs? | One managed customer per tenant; multiple sites/legal entities |
| D-002 | Database | MySQL 8 or validated MariaDB? | Choose one primary engine after compatibility testing |
| D-003 | Backend | Framework/version | Laravel modular monolith, version pinned in ADR |
| D-004 | Frontend | Vue or React | Vue 3 proposal |
| D-005 | Isolation tier | Shared schema, DB-per-tenant, dedicated | Shared with strict tests for standard tier; dedicated option |
| D-006 | Monitoring | Zabbix / Prometheus / mixed | Zabbix infra; Prometheus app metrics as needed |
| D-007 | Security engine | Wazuh or alternative | Integrate Wazuh after fit/licensing review |
| D-008 | Agent data | Which checks/fields approved? | Read-only minimum inventory first |
| D-009 | Remote action | In scope? | Defer arbitrary shell; typed approved jobs only |
| D-010 | Bitrix24 ownership | Which system owns tickets/personnel? | Per-entity source-of-truth mapping |
| D-011 | On-prem license | Offline validation/update policy? | Signed license with defined grace/renewal |
| D-012 | Retention | Retention by data class? | Define before pilot |
| D-013 | SLA | Calendar, pause and exclusion semantics? | Formal service-level specification per package |
| D-014 | ISMS | Which frameworks and scope? | Configurable ISO/IEC 27001:2022 support |
| D-015 | Domains | API/portal hostnames? | Environment/config driven, never hard-coded |

## Risks and mitigations

- **Tenant data leakage:** trusted tenant context, scoped workers/cache/storage, adversarial isolation tests and security review.
- **Agent compromise/misuse:** least privilege, signed packages, short-lived enrollment, revocation and no arbitrary command execution.
- **Alert noise:** deduplication, maintenance windows, correlation, severity mapping and pilot tuning.
- **Integration instability:** adapters, compatibility matrix, retries/dead-letter, reconciliation and connector health.
- **Overbuilding:** modular monolith, vertical slices, pilot feedback and acceptance gates.
- **Confusing tooling with certification:** clearly position as ISMS support; organization remains responsible for scope, risk and evidence.
- **Privacy/telemetry overcollection:** minimization, purpose/retention rules, access restriction and customer disclosure.

## ADR process
Each binding decision records context, decision, alternatives, consequences, security/privacy impact, migration/rollback, owner and date.

Suggested first ADRs:
- ADR-001 tenant and customer boundary.
- ADR-002 modular monolith/module boundaries.
- ADR-003 transactional database and migration policy.
- ADR-004 agent identity/enrollment/update security.
- ADR-005 monitoring engine and event adapter.
- ADR-006 SaaS/dedicated/on-prem deployment profiles.
