import 'package:dio/dio.dart';
import 'models/room_details_models.dart';
class RoomDetailsRepository { final Dio client; RoomDetailsRepository(this.client); Future<RoomDetailsModel> load(String id,{String locale='en'})async{final response=await client.get('/room-types/$id/details',queryParameters:{'locale':locale});return RoomDetailsModel.fromJson(Map<String,dynamic>.from(response.data as Map));} }
