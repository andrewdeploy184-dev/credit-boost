export function formatCurrencyShort(amount: number): string {
  return `Ksh ${amount.toLocaleString('en-KE')}`;
}

export function maskPhone(phone: string): string {
  const cleaned = phone.replace(/\D/g, '');
  if (cleaned.length < 10) return phone;
  const local = cleaned.startsWith('254') ? cleaned.substring(3) : cleaned;
  return `0${local.substring(0, 3)}****${local.substring(7)}`;
}

export function normalizePhone(phone: string): string {
  const cleaned = phone.replace(/[^\d+]/g, '');
  if (cleaned.startsWith('+254')) return cleaned.substring(1);
  if (cleaned.startsWith('254')) return cleaned;
  if (cleaned.startsWith('0')) return '254' + cleaned.substring(1);
  return '254' + cleaned;
}

export function validateKenyanId(id: string): string | null {
  if (!id.trim()) return 'ID number is required';
  if (!/^\d+$/.test(id.trim())) return 'ID must contain only numbers';
  if (id.trim().length < 7 || id.trim().length > 8) return 'ID must be 7-8 digits';
  return null;
}

export function validateKenyanPhone(phone: string): string | null {
  const cleaned = phone.replace(/\s/g, '');
  if (!cleaned) return 'Phone number is required';
  const normalized = normalizePhone(cleaned);
  if (!/^254[17]\d{8}$/.test(normalized)) {
    return 'Enter a valid Kenyan phone number (e.g., 0712345678)';
  }
  return null;
}
