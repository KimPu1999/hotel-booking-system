import { describe, expect, it } from 'vitest';
import { messages } from './i18n';

describe('admin localization', () => {
  it('contains English and Myanmar dashboard labels', () => {
    expect(messages.en.dashboard).toBe('Dashboard');
    expect(messages.my.dashboard).toBe('ဒက်ရှ်ဘုတ်');
  });
});
