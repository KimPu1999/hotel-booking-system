import 'package:dio/dio.dart';
import 'models/home_models.dart';
class HomeRepository { final Dio client; HomeRepository(this.client); Future<HomeResponse> load({String locale='en'}) async { final response=await client.get('/home',queryParameters:{'locale':locale}); return HomeResponse.fromJson(Map<String,dynamic>.from(response.data as Map)); } }
