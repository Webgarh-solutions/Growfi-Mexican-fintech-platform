export const parseDate = (dateStr) => new Date(dateStr);

export const inRangeHelper = (start, end) => (dateStr) => {
  const d = new Date(dateStr);
  if (start && d < start) return false;
  if (end && d > end) return false;
  return true;
};

export const filterByDate = (data, key, start, end) => {
  const inRange = inRangeHelper(start, end);
  return (!start && !end) ? data : data.filter(item => inRange(item[key]));
};

export const computeAverage = (cards, key) => {
  if (!cards.length) return 0;

  const sum = cards.reduce((total, card) => {
    const val = typeof card[key] === 'string'
      ? parseFloat(card[key].replace('%',''))
      : Number(card[key]);
    return total + (isNaN(val) ? 0 : val);
  }, 0);

  return sum / cards.length;
};

export const getPunctualityBadge = (avg) => {
  if (avg >= 0 && avg <= 96) return 'Deficiente';
  if (avg >= 97 && avg <= 98) return 'REGULAR';
  if (avg >= 99) return 'Muy Bueno';
  return '';
};

export const getCreditAgeInYears = (cards) => {
  if (!cards || cards.length === 0) return 0;

  const oldestDate = cards
    .map(card => new Date(card.opening_date))
    .reduce((min, current) => current < min ? current : min);

  const now = new Date();
  let years = now.getFullYear() - oldestDate.getFullYear();

  const monthDiff = now.getMonth() - oldestDate.getMonth();
  const dayDiff = now.getDate() - oldestDate.getDate();

  if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
    years -= 1;
  }

  return years;
};