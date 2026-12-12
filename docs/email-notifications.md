# Email notifications

Email templates are versioned by notification type and channel. Rendering should select the recipient locale and a published version, record the rendered delivery, and never expose internal notes or sensitive payment data.

SMTP/provider credentials, unsubscribe enforcement, bounce/complaint callbacks, and queue workers are not configured. Until configured, the system must not claim email delivery.
