import 'package:dio/dio.dart';
import '../storage/secure_token_storage.dart';

/// One authenticated API client for all mobile repositories.
/// Supply --dart-define=API_BASE_URL=... for a device or deployed API.
class LuxoraApiClient {
  static const defaultBaseUrl = 'http://localhost:8000/api/v1';
  final SecureTokenStorage storage;
  late final Dio dio;

  LuxoraApiClient({SecureTokenStorage? storage}) : storage = storage ?? SecureTokenStorage() {
    dio = Dio(BaseOptions(
      baseUrl: const String.fromEnvironment('API_BASE_URL', defaultValue: defaultBaseUrl),
      headers: {'Accept': 'application/json'},
      validateStatus: (status) => status != null && status < 500,
    ));
    dio.interceptors.add(InterceptorsWrapper(onRequest: (options, handler) async {
      final token = await this.storage.read();
      if (token != null && token.isNotEmpty) options.headers['Authorization'] = 'Bearer $token';
      options.headers['X-Request-ID'] ??= _requestId();
      handler.next(options);
    }));
  }

  static String _requestId() => 'mobile-${DateTime.now().microsecondsSinceEpoch}';
}
