// utils/formatCurrency.js
const normalizeCurrencyCode = (code) => {
  const corrections = {
    MX: 'MXN',
    US: 'USD',
    EU: 'EUR',
  };
  return corrections[code] || code;
};

export const formatCurrency = (amount, currencyCode = 'USD') => {
  const safeCurrency = normalizeCurrencyCode(currencyCode);

  if (!amount || isNaN(amount)) return '-';

  try {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: safeCurrency,
      maximumFractionDigits: 2
    }).format(amount);
  } catch {
    return amount; // fallback in case of other issues
  }
};

