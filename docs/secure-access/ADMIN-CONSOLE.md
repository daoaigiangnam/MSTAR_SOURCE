# Foundation v0.5 – Administration Console

## Included
A browser-based administration console is served at `/admin.html`. It uses the existing same-origin PHP session, CSRF token, login, MFA, and user-administration APIs. No third-party JavaScript or CSS packages are loaded.

## User flow
1. Open `/admin.html`.
2. Sign in with the platform username/email and password.
3. On first MFA enrollment, copy the displayed Base32 key into an authenticator application and enter its current six-digit code.
4. On later sign-ins, enter the six-digit code from the enrolled authenticator.
5. The console loads users and provides account creation, role assignment, account activation, and deactivation.

## Security notes
- The console never stores passwords, MFA secrets, or session tokens in browser storage.
- API calls use same-origin credentials and the session-bound `X-CSRF-Token` header for state-changing requests.
- User data is inserted into the DOM using text nodes/textContent to avoid interpreting names or email addresses as HTML.
- Authorization remains server-side. Hiding or changing UI controls is not an authorization boundary.
- The console is a first administration surface, not a complete IAM product. It does not yet include permission matrix editing, customer tenant assignment, session inventory, MFA reset approvals, or audit-log search.

## Deployment
The static file is served by the existing Nginx public document root. Rebuild/restart is not required for a bind-mounted source deployment; for image-based deployments, rebuild the application image or deploy the updated source artifact. Confirm the page is reachable over HTTPS before production use.
