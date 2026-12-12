import 'package:flutter/material.dart';
import 'core/theme/app_theme.dart';
import 'core/theme/app_colors.dart';
import 'features/home/presentation/home_screen.dart';
import 'features/rooms/presentation/rooms_screen.dart';
import 'features/profile/presentation/profile_screen.dart';
import 'shared/widgets/brand.dart';
void main()=>runApp(const LuxoraApp());
class LuxoraApp extends StatefulWidget{const LuxoraApp({super.key});@override State<LuxoraApp> createState()=>_LuxoraAppState();}
class _LuxoraAppState extends State<LuxoraApp>{ThemeMode mode=ThemeMode.system;@override Widget build(BuildContext context)=>MaterialApp(title:'LUXORA',theme:AppTheme.light,darkTheme:AppTheme.dark,themeMode:mode,home:Splash(onReady:()=>Navigator.of(context).pushReplacement(MaterialPageRoute(builder:(_)=>Shell(onTheme:(v)=>setState(()=>mode=v))))));}
class Splash extends StatefulWidget{final VoidCallback onReady;const Splash({super.key,required this.onReady});@override State<Splash> createState()=>_SplashState();}
class _SplashState extends State<Splash> with SingleTickerProviderStateMixin{late final AnimationController controller;@override void initState(){super.initState();controller=AnimationController(vsync:this,duration:const Duration(milliseconds:350))..forward();WidgetsBinding.instance.addPostFrameCallback((_)=>Future<void>.delayed(const Duration(milliseconds:450),widget.onReady));}@override void dispose(){controller.dispose();super.dispose();}@override Widget build(BuildContext context)=>Scaffold(backgroundColor:AppColors.brown,body:FadeTransition(opacity:controller,child:const Center(child:LuxoraLogo(dark:true))));}
class Shell extends StatefulWidget{final ValueChanged<ThemeMode> onTheme;const Shell({super.key,required this.onTheme});@override State<Shell> createState()=>_ShellState();}
class _ShellState extends State<Shell>{int index=0;final labels=['Home','Rooms','Offers','Profile'];@override Widget build(BuildContext context)=>Scaffold(body:SafeArea(child:index==0?const HomeScreen():index==1?const RoomsScreen():index==3?const ProfileScreen():Center(child:Text('${labels[index]} — Phase 10 preview'))),bottomNavigationBar:NavigationBar(selectedIndex:index,onDestinationSelected:(v)=>setState(()=>index=v),destinations:labels.map((x)=>NavigationDestination(icon:const Icon(Icons.circle_outlined),label:x)).toList()),floatingActionButton:index==3?FloatingActionButton(onPressed:()=>widget.onTheme(ThemeMode.dark),child:const Icon(Icons.dark_mode)):null);}
