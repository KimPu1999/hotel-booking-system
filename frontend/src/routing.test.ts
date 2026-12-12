import { describe, expect, it } from 'vitest';
import { isAdminPath } from './routing';

describe('unified frontend route ownership', () => {
  it('keeps the customer root public and scopes admin routes', () => {
    expect(isAdminPath('/')).toBe(false);
    expect(isAdminPath('/hotels')).toBe(false);
    expect(isAdminPath('/admin')).toBe(true);
    expect(isAdminPath('/admin/login')).toBe(true);
  });
});
