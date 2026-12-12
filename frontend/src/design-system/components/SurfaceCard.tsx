import { HTMLAttributes } from 'react';

export function SurfaceCard({className='',...props}:HTMLAttributes<HTMLElement>){return <article {...props} className={`lx-surface-card${className?` ${className}`:''}`}/>}
