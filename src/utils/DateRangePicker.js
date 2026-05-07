import React, { useEffect, useState } from 'react';

function DateRangePicker({ user_register_date, startDate, endDate, setStartDate, setEndDate }) {
  const registerDate = new Date(user_register_date);
  const currentDate = new Date();

  const [selectedMonthYear, setSelectedMonthYear] = useState('');

  const months = [
    'Enero', 'Febrero', 'Marzo', 'Abril',
    'Mayo', 'Junio', 'Julio', 'Agosto',
    'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
  ];

  const getMonthYearOptions = () => {
    const options = [];
    const date = new Date(registerDate.getFullYear(), registerDate.getMonth(), 1);

    while (
      date.getFullYear() < currentDate.getFullYear() ||
      (date.getFullYear() === currentDate.getFullYear() && date.getMonth() <= currentDate.getMonth())
    ) {
      const value = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
      const label = `${months[date.getMonth()]} ${date.getFullYear()}`;
      options.push({ value, label });

      date.setMonth(date.getMonth() + 1);
    }

    return options;
  };

  const formatDateRange = (value) => {
    const [year, month] = value.split('-').map(Number);
    const start = `${year}-${String(month).padStart(2, '0')}-01`;
    const lastDay = new Date(year, month, 0).getDate();
    const end = `${year}-${String(month).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
    return { start, end };
  };

  useEffect(() => {
    if (selectedMonthYear) {
      const { start, end } = formatDateRange(selectedMonthYear);
      setStartDate(start);
      setEndDate(end);
    } else {
      setStartDate('');
      setEndDate('');
    }
  }, [selectedMonthYear]);

  const resetDates = () => {
    setSelectedMonthYear('');
    setStartDate('');
    setEndDate('');
  };

  return (
    <div className="d-flex justify-content-center mb-4 gap-3">
      <div>
        <label>Selecciona un mes:</label><br />
        <select value={selectedMonthYear} onChange={e => setSelectedMonthYear(e.target.value)}>
          <option value="">Mes y año</option>
          {getMonthYearOptions().map(opt => (
            <option key={opt.value} value={opt.value}>{opt.label}</option>
          ))}
        </select>
      </div>

      <div>
        <label>&nbsp;</label><br />
        <button
          className="bg-gray-200 text-black px-3 py-1 rounded hover:bg-gray-300 transition"
          onClick={resetDates}
          type="button"
        >
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16">
            <path fill="#838383" d="M16 8c0 4.418-3.582 8-8 8S0 12.418 0 8 3.582 0 8 0v1.6A6.406 6.406 0 0 0 1.7 6.89a6.414 6.414 0 0 0 .76 4.31A6.392 6.392 0 0 0 5.82 14.02c1.41.51 2.96.5 4.37-.02a6.41 6.41 0 0 0 3.36-2.83 6.417 6.417 0 0 0 .76-4.31A6.415 6.415 0 0 0 12.11 3.1L10.4 4.8V0h4.8L13.24 1.96a7.948 7.948 0 0 1 2.04 2.72A8.003 8.003 0 0 1 16 8Z"/>
          </svg>
        </button>
      </div>
    </div>
  );
}

export default DateRangePicker;
