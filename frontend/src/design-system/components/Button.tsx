import { ButtonHTMLAttributes, ReactNode } from 'react';

type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger' | 'success';
type ButtonSize = 'sm' | 'md' | 'lg';

export type ButtonProps = ButtonHTMLAttributes<HTMLButtonElement> & {
  variant?: ButtonVariant;
  size?: ButtonSize;
  loading?: boolean;
  leading?: ReactNode;
  trailing?: ReactNode;
};

export function Button({variant='primary',size='md',loading=false,leading,trailing,children,disabled,className='',...props}:ButtonProps){
  return <button {...props} disabled={disabled||loading} className={`lx-button lx-button-${variant} lx-button-${size}${className?` ${className}`:''}`} aria-busy={loading||undefined}>{loading?<span className="lx-button-spinner" aria-hidden="true"/>:leading}{children}{!loading&&trailing}</button>;
}
