# MFA Repair Root Cause

The backend MFA setup route and service existed, but the page had no loading/duplicate-submit state and displayed only the manual URI; it did not render a QR code. The admin fetch client also needed the XSRF header for state-changing requests. The enrollment route is correctly allowed through the restricted MFA middleware while dashboard routes remain protected.
