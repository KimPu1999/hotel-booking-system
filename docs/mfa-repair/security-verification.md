# MFA Security Verification

MFA remains mandatory for platform super-admin roles. Setup requires an authenticated restricted session; dashboard access remains blocked until enrollment. TOTP secrets are encrypted by the User model cast, recovery codes are hashed, verification is rate-limited, and TOTP replay steps are recorded. QR generation is local in the admin bundle; secrets are not sent to a QR service.
