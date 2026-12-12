# Mobile authentication

The mobile foundation includes `SecureTokenStorage`, `AuthRepository`, explicit `AuthStatus` values, login, onboarding, and email-verification screens. Tokens are never written to Shared Preferences. The production app must connect the repository to a single Riverpod controller and GoRouter redirect guard before release.

