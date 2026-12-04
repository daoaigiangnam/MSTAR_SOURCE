# 8. Deployment and operations

## Deployment profiles
- **Shared SaaS:** shared app/database infrastructure with strict tenant isolation and tenant-aware queues/storage.
- **Dedicated SaaS:** dedicated customer app/data resources; only approved operational metadata is centrally visible.
- **On-premise:** customer-controlled app, database, queue and storage with local integrations.
- **Hybrid:** local collector/deployment forwards only approved normalized data according to a documented sync policy.

## Reference topology
```text
Internet / Customer Network
       |
    WAF / Edge
       |
 Reverse Proxy / TLS
       |
 Web + API Application
       |
   Redis / Queue
    |        |
 Workers  Scheduler
       |
 Transaction DB
       |
 Object Storage

Adjacent systems: Zabbix, Wazuh, Grafana,
Prometheus, Loki, SMTP and notification providers.
```

Small deployments may colocate components. Production sizing follows measured load, availability target and customer count.

## Environments and delivery
Maintain Development, Automated Test, Staging/UAT and Production separately.

Pipeline:
1. Pull request and review.
2. Automated tests, static analysis, dependency and secret scans.
3. Build immutable application/agent artifacts.
4. Publish signed packages and release metadata.
5. Deploy to staging and run smoke/integration/migration tests.
6. Approve production rollout.
7. Monitor release health and rollback criteria.

Use backward-compatible DB migrations for rolling deployments. Destructive changes require explicit backup, approval and recovery plan.

## Backup and recovery
Define RPO/RTO by tier; database and point-in-time backups; object storage backup/versioning; configuration/secret recovery; offsite/immutable copy; scheduled restore tests; tenant export/recovery; disaster recovery runbook.

A successful backup job is not proof of recoverability; test restore and application consistency.

## Observability
Monitor API availability/latency, auth failures, queue age/depth, DB health, object storage, agent ingestion/rejection, connector health/sync lag, notification failures, worker crashes and privileged actions.

Propagate request/event IDs. Redact secrets and unnecessary personal data.

## Operational runbooks
Customer onboarding; tenant provisioning; collector/agent enrollment; agent revocation; monitoring setup; credential rotation; SLA changes; data export/termination; backup restore; security incident; agent rollback; release and DB migration.
