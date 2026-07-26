# Security Guidelines for ATU Student Portal

## Authentication & Authorization

### Password Security
- All passwords are hashed using bcrypt (cost factor: 10)
- Minimum password requirements:
  - 8 characters minimum
  - At least one uppercase letter
  - At least one lowercase letter
  - At least one number
  - At least one special character (!@#$%^&*)
- Password history tracking (cannot reuse last 5 passwords)
- Mandatory password reset every 90 days

### Session Management
- Session timeout after 30 minutes of inactivity
- Session tokens are cryptographically random (256-bit)
- Secure cookies with HttpOnly and Secure flags
- One active session per user (login from different device logs out previous)
- Session data stored in database with encryption

### Failed Login Protection
- Maximum 5 failed login attempts
- Lockout for 15 minutes after exceeding attempts
- Email notification sent on account lockout
- Lockout tracked in audit log

## CSRF Protection

- CSRF tokens generated for all forms
- Tokens are unique per session and per form
- Token validation on all POST/PUT/DELETE requests
- SameSite cookie attribute set to 'Strict'

## Input Validation & Sanitization

### Server-Side Validation
- All user inputs validated on server
- Type checking (int, string, email, etc.)
- Length restrictions enforced
- File type/size restrictions for uploads
- Regular expression matching where applicable

### SQL Injection Prevention
- Prepared statements for all database queries
- Parameterized queries using bound parameters
- Input sanitization using htmlspecialchars()
- No dynamic SQL construction

### XSS Prevention
- All user-generated content HTML entity encoded
- Content Security Policy (CSP) headers configured
- Strict CSP: `script-src 'self'`
- No inline scripts allowed
- DOMPurify library for rich text content

## File Upload Security

- MIME type validation (whitelist approach)
- File size limits: 5MB per file, 20MB per student per semester
- File stored outside webroot
- Filename randomization (UUID-based)
- Upload directory has no execute permissions
- Virus scanning available (ClamAV integration)

### Allowed File Types
- Documents: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX
- Images: JPG, JPEG, PNG, GIF (max 2MB)
- Archives: ZIP (max 10MB)
- Code: TXT, PY, JAVA, CPP, JS

## API Security

### Authentication
- Bearer token authentication for API requests
- Tokens expire after 24 hours
- Token refresh endpoint provided
- Rate limiting: 100 requests per minute per user

### CORS Configuration
```php
Allowed Origins: Same origin only (no wildcard)
Allowed Methods: GET, POST, PUT, DELETE
Allowed Headers: Content-Type, Authorization
Allow Credentials: true
```

### Rate Limiting
- Login endpoint: 5 requests per minute per IP
- API endpoints: 100 requests per minute per user
- File upload: 10 uploads per hour per user
- Exceeding limits returns 429 (Too Many Requests)

## Database Security

### Access Control
- Separate MySQL user for application (read/write)
- Separate user for backups (read-only)
- Principle of least privilege applied
- No root password in application config

### Encryption
- Sensitive data encrypted at rest (AES-256)
- Sensitive fields in database:
  - Passwords (hashed, not encrypted)
  - Session data
  - API tokens
  - Payment information

### Backups
- Daily automated backups
- Backups encrypted and stored off-site
- Backup retention: 30 days
- Disaster recovery plan tested quarterly

## Data Privacy

### Personal Data
- Compliant with data protection regulations
- User consent for data collection
- Privacy policy available
- Data retention policy: 3 years after graduation
- Right to access and deletion implemented

### Payment Information
- Credit card data never stored
- Payment gateway integration (Stripe/PayPal)
- Tokenization for recurring payments
- PCI DSS compliance for payment processing

## Network Security

### HTTPS/TLS
- HTTPS required for all connections
- TLS 1.2 minimum
- SSL/TLS certificate from trusted CA
- HSTS header: `max-age=31536000; includeSubDomains`

### Headers
```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=()
Content-Security-Policy: script-src 'self'; style-src 'self' 'unsafe-inline'; font-src 'self'
```

## Service Worker Security

- Service Worker registered only on HTTPS (localhost allowed for dev)
- Cache versioning to prevent serving stale content
- Cache expiration policies implemented
- Offline content limited to non-sensitive data
- Cached data encrypted in IndexedDB

## Code Security

### Dependencies
- Regular dependency updates via Composer/npm
- Security vulnerability scanning (Snyk/Dependabot)
- No direct eval() execution
- No dynamic require() with user input

### Error Handling
- Generic error messages to users
- Detailed error logs server-side only
- No stack traces in production
- Proper exception handling throughout

## Admin Security

### Admin Accounts
- Two-factor authentication required
- Admin login notifications
- Admin actions logged with timestamps
- Role separation (Super Admin, Admin, Moderator)

### Admin Permissions
- Cannot modify own role
- Cannot delete own account
- Cannot disable audit logging
- Admin password cannot be same as user password

## Testing & Monitoring

### Security Testing
- OWASP Top 10 compliance checks
- SQL injection testing
- XSS vulnerability scanning
- CSRF token validation testing
- File upload security testing

### Monitoring
- Real-time intrusion detection
- Failed login attempt tracking
- Unusual activity alerts
- Log aggregation and analysis
- Daily security email reports

## Incident Response

### Security Incident Procedure
1. Isolate affected systems
2. Preserve evidence/logs
3. Notify stakeholders
4. Investigate root cause
5. Deploy fix/patch
6. Verify fix effectiveness
7. Post-incident review

### Contact
- Security Issues: security@atu.edu.gh
- Technical Support: support@atu.edu.gh
- Incident Reporting: incidents@atu.edu.gh

## Compliance

- GDPR compliant for EU users
- CCPA compliant for California users
- Local data protection laws compliance
- Educational data privacy standards
- PCI DSS for payment processing

## Security Checklist for Deployment

- [ ] Enable HTTPS with valid certificate
- [ ] Set APP_DEBUG=false
- [ ] Disable phpMyAdmin in production
- [ ] Configure strong database passwords
- [ ] Enable database encryption
- [ ] Set up automated backups
- [ ] Configure firewall rules
- [ ] Enable rate limiting
- [ ] Set up intrusion detection
- [ ] Configure email notifications
- [ ] Enable audit logging
- [ ] Test disaster recovery
- [ ] Review and harden server configuration
- [ ] Set up monitoring and alerting
- [ ] Document security procedures

---

**Last Updated:** July 2026
