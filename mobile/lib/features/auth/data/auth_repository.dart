import 'package:dio/dio.dart';
import '../../../core/storage/secure_token_storage.dart';
class AuthRepository { final Dio client; final SecureTokenStorage storage; AuthRepository(this.client,this.storage); Future<Map<String,dynamic>> login(String email,String password,{String deviceName='mobile'}) async { final response=await client.post('/auth/login',data:{'email':email,'password':password,'device_name':deviceName}); final data=Map<String,dynamic>.from(response.data['data']); await storage.save(data['token'] as String); return data; } Future<void> logout()=>storage.clear(); }
