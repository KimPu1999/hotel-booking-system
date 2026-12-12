# MFA API Verification

Routes verified: `GET /api/v1/admin/auth/mfa/status`, `POST /setup`, `POST /confirm`, `POST /verify`, and `POST /recovery`. The setup endpoint preserves an existing pending secret and returns an `otpauth` URI. The frontend sends cookies and `X-XSRF-TOKEN`.
