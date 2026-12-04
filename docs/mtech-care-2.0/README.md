# M-Tech Care 2.0 — Documentation

**Direction:** Hybrid MSP + Enterprise IT Management  
**Deployment:** Multi-tenant SaaS, dedicated SaaS and on-premise  
**Agents:** Windows, macOS and Linux  
**Status:** Conceptual blueprint; production decisions require ADR approval.

## Documents
1. [Product vision](01-product-vision.md)
2. [System architecture](02-system-architecture.md)
3. [Modules and workflows](03-modules-and-workflows.md)
4. [Data architecture](04-data-architecture.md)
5. [Endpoint agent](05-agent-architecture.md)
6. [API and integrations](06-api-and-integrations.md)
7. [Security and ISO 27001](07-security-and-governance.md)
8. [Deployment and operations](08-deployment-and-operations.md)
9. [Roadmap and acceptance](09-roadmap-and-acceptance.md)
10. [Open decisions and risks](10-open-decisions.md)
11. [Architecture Decision Records](adr/README.md)

## Core principles
- Build M-Tech Care business capabilities; integrate mature specialist engines.
- Design tenant isolation and deployment profiles from the foundation.
- Start with a modular monolith and explicit boundaries; extract services only when justified.
- Treat endpoint agents as security-sensitive software.
- Keep raw metrics/logs out of the transactional ITSM database.
- Make integrations observable, retry-safe and auditable.

This blueprint is a proposal, not an approved production specification or evidence of ISO certification. Binding choices must be recorded as ADRs.
