import { createContext, ReactNode, useContext, useEffect, useMemo, useState } from 'react';

const api=import.meta.env.VITE_API_BASE_URL||'http://127.0.0.1:8000/api/v1';
const tokenKey='luxora_customer_token';
export type Customer={id:string;name:string;email:string;platform_role?:string;status?:string};
export type AuthStatus='initializing'|'guest'|'authenticating'|'authenticated'|'session-expired'|'error';
type AuthContextValue={status:AuthStatus;user:Customer|null;error:string;login:(email:string,password:string)=>Promise<void>;register:(name:string,email:string,password:string,confirmation:string)=>Promise<void>;forgot:(email:string)=>Promise<void>;logout:()=>Promise<void>};
const AuthContext=createContext<AuthContextValue|null>(null);

async function read(response:Response){const body=await response.json().catch(()=>({}));if(!response.ok||body.success===false)throw new Error(body.message||`Request failed (${response.status})`);return body}
function headers(){const token=sessionStorage.getItem(tokenKey);return {'Accept':'application/json','Content-Type':'application/json',...(token?{Authorization:`Bearer ${token}`}:{})}}

export function AuthProvider({children}:{children:ReactNode}){
  const [status,setStatus]=useState<AuthStatus>('initializing'); const [user,setUser]=useState<Customer|null>(null); const [error,setError]=useState('');
  useEffect(()=>{const token=sessionStorage.getItem(tokenKey);if(!token){setStatus('guest');return}fetch(`${api}/auth/me`,{headers:headers()}).then(read).then(body=>{setUser(body.data?.user||null);setStatus('authenticated')}).catch(()=>{sessionStorage.removeItem(tokenKey);setUser(null);setStatus('session-expired')})},[]);
  const value=useMemo<AuthContextValue>(()=>({status,user,error,async login(email,password){setStatus('authenticating');setError('');try{const body=await read(await fetch(`${api}/auth/login`,{method:'POST',headers:headers(),body:JSON.stringify({email,password,device_name:'luxora-web'})}));sessionStorage.setItem(tokenKey,body.data.token);setUser(body.data.user);setStatus('authenticated')}catch(e){const message=e instanceof Error?e.message:'Unable to sign in';setError(message);setStatus('error');throw e}},async register(name,email,password,confirmation){setStatus('authenticating');setError('');try{await read(await fetch(`${api}/auth/register`,{method:'POST',headers:headers(),body:JSON.stringify({name,email,password,password_confirmation:confirmation,terms_accepted:true})}));const body=await read(await fetch(`${api}/auth/login`,{method:'POST',headers:headers(),body:JSON.stringify({email,password,device_name:'luxora-web'})}));sessionStorage.setItem(tokenKey,body.data.token);setUser(body.data.user);setStatus('authenticated')}catch(e){const message=e instanceof Error?e.message:'Unable to create account';setError(message);setStatus('error');throw e}},async forgot(email){await read(await fetch(`${api}/auth/forgot-password`,{method:'POST',headers:headers(),body:JSON.stringify({email})}))},async logout(){const token=sessionStorage.getItem(tokenKey);if(token)await fetch(`${api}/auth/logout`,{method:'POST',headers:headers()}).catch(()=>undefined);sessionStorage.removeItem(tokenKey);setUser(null);setError('');setStatus('guest')}}),[status,user,error]);
  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
export function useAuth(){const context=useContext(AuthContext);if(!context)throw new Error('useAuth must be used inside AuthProvider');return context}
