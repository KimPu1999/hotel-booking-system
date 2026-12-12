# Password recovery

Forgot-password responses are generic whether or not an account exists. Laravel's password broker owns token generation and expiration. Successful resets hash the new password, consume the token, revoke customer tokens, and do not automatically authenticate the user. Reset tokens must never appear in logs or API responses.

