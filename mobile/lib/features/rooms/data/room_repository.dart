import 'package:dio/dio.dart';
import 'models/room_models.dart';
class RoomRepository { final Dio client; RoomRepository(this.client); Future<List<RoomTypeModel>> list({String? keyword}) async { final response=await client.get('/room-types',queryParameters:{if(keyword!=null&&keyword.isNotEmpty)'keyword':keyword}); final list=(response.data['data'] as List? ?? const []); return list.whereType<Map>().map((e)=>RoomTypeModel.fromJson(Map<String,dynamic>.from(e))).toList(); } }
