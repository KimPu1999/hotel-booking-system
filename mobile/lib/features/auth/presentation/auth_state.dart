enum AuthStatus { initializing, unauthenticated, authenticating, verificationRequired, authenticated, offlineUnverified, sessionExpired, error }
class AuthState { final AuthStatus status; final String? message; final Map<String,dynamic>? user; const AuthState(this.status,{this.message,this.user}); }
