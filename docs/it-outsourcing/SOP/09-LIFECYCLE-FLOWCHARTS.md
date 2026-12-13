# Lifecycle Flowcharts and Control Gates

**Document ID:** MSTAR-ITOS-SOP-GOV-009 | **Version:** 1.0.0 | **Status:** Draft

## End-to-end customer lifecycle
```mermaid
flowchart TD
 A[Lead /<br/>Opportunity] --> B[PRE-SERVICE]
 B --> C{Contract and<br/>scope approved?}
 C -- No --> B
 C -- Yes --> D[Transition and<br/>Onboarding]
 D --> E{Readiness and<br/>customer<br/>acceptance?}
 E -- No --> F[Remediate /<br/>approved<br/>exception]
 F --> D
 E -- Yes --> G[Steady-State<br/>Operations]
 G --> H[Service<br/>Governance]
 H --> G
 H --> I{Renew, expand<br/>or exit?}
 I -- Renew / Expand --> B
 I -- Exit --> J[Exit Planning<br/>and Handover]
 J --> K[Access<br/>Revocation and<br/>Reconciliation]
 K --> L[Closure and<br/>Archive]
```

## PRE-SERVICE gate
```mermaid
flowchart LR
 A[Qualify] --> B[Requirements<br/>and scope]
 B --> C[Infrastructure<br/>assessment]
 C --> D[Solution and<br/>costing]
 D --> E[Contract and<br/>SLA]
 E --> F{Approved and<br/>effective?}
 F -- No --> B
 F -- Yes --> G[Operations<br/>handover]
```

## Onboarding gate
```mermaid
flowchart TD
 A[Sales handover] --> B[Discover and<br/>baseline]
 B --> C[Access and<br/>documentation]
 C --> D[Configure ITSM,<br/>SLA and<br/>monitoring]
 D --> E[Test staffing,<br/>runbooks and<br/>escalation]
 E --> F{Critical gaps?}
 F -- Yes --> G[Remediate or<br/>authorized<br/>exception]
 G --> E
 F -- No --> H[Internal<br/>approval]
 H --> I[Customer<br/>acceptance]
 I --> J[Go-live and<br/>hypercare]
```

## Operations control loop
```mermaid
flowchart TD
 A[Ticket / Alert<br/>/ Request] --> B[Verify<br/>identity,<br/>authority and<br/>scope]
 B --> C{Authorized and<br/>in scope?}
 C -- No --> D[Reject /<br/>clarify /<br/>commercial<br/>change]
 C -- Yes --> E[Classify and<br/>prioritize]
 E --> F[Assign owner<br/>and SLA clock]
 F --> G[Diagnose /<br/>fulfill /<br/>change]
 G --> H{Approval or<br/>escalation<br/>needed?}
 H -- Yes --> I[Obtain approval<br/>/ escalate]
 I --> G
 H -- No --> J[Validate<br/>outcome]
 J --> K[Communicate and<br/>update evidence]
 K --> L[Close / link<br/>problem /<br/>improve]
```

## Governance loop
```mermaid
flowchart TD
 A[Period close] --> B[Extract source<br/>records]
 B --> C[Validate data<br/>and SLA rules]
 C --> D[Build KPI and<br/>service report]
 D --> E[Quality<br/>approval]
 E --> F[Customer<br/>service review]
 F --> G[Actions, owners<br/>and due dates]
 G --> H[Track and<br/>verify<br/>effectiveness]
 H --> A
```

## Exit control
```mermaid
flowchart TD
 A[Termination<br/>notice] --> B[Validate<br/>contract and<br/>appoint Exit<br/>Manager]
 B --> C[Inventory<br/>service,<br/>assets, data<br/>and open work]
 C --> D[Approve exit<br/>and transfer<br/>plan]
 D --> E[Transfer<br/>knowledge and<br/>assets]
 E --> F{Receiver<br/>accepts?}
 F -- No --> G[Resolve defects<br/>/ exception]
 G --> E
 F -- Yes --> H[Cutover and<br/>revoke access]
 H --> I[Remove agents,<br/>tools and<br/>integrations]
 I --> J[Reconcile data,<br/>finance and<br/>suppliers]
 J --> K[Customer<br/>closure<br/>sign-off]
 K --> L[Archive<br/>evidence]
```

## Decision gates — no bypass without authorized exception
| Gate | Minimum evidence | Block condition |
|---|---|---|
| Opportunity | Qualification and capacity decision | Capability or risk not accepted |
| Scope | Approved scope, exclusions and responsibilities | Material ambiguity |
| Contract | Executed agreement and SLA | No authority or unachievable SLA |
| Handover | Complete commitment and risk transfer | Critical commitments unknown |
| Go-live | Tested access, ticketing, monitoring, coverage and recovery | Critical security/continuity gap |
| Production change | Risk, approval, test and rollback | Missing authorization or rollback |
| Ticket closure | Resolution, validation and communication | No evidence/outcome |
| Monthly review | Validated data and approved report | Unreconciled metrics |
| Exit | Receiver acceptance, data disposition and access revocation | Residual privileged access or unowned critical work |

Flowcharts describe the control logic; detailed work instructions and customer-specific authority remain in each SOP and service pack.