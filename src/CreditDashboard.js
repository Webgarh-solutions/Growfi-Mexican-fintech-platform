// CreditDashboard.js
import React, { useState } from 'react';
import {
  DateRangePicker,
  filterByDate,
  computeAverage,
  getPunctualityBadge,
  getCreditAgeInYears,
} from './utils';

import {
  PaymentTimelinessSection,
  CreditUtilizationSection,
  ActiveCreditsSection,
  CreditAgeExperienceSection,
  RecentInquiriesSection,
  FicoScoreSummary,
  AlertsSection,
} from './components';



const userData = window.myUserData.user_data || {};
const ficoScore = window.myUserData.fico_score;
const ficoScoreDate = window.myUserData.format_score_date;
const chartUrl = window.myUserData.chart_url;
const creditReportUrl = window.myUserData.credit_report_url;
const user_register_date = window.myUserData.user_registered_date;
const fico_score_badge = window.myUserData.fico_score_badge;

function CreditDashboard() {

  const [startDate, setStartDate] = useState('');
  const [endDate, setEndDate] = useState('');

  // Normalize input to ensure date = 01
  const normalizeToFirstOfMonth = (dateStr) => {
    const d = new Date(dateStr);
    d.setDate(1);
    return d;
  };

  const normalizeToLastDayOfMonth = (dateStr) => {
    const date = new Date(dateStr);
    return new Date(date.getFullYear(), date.getMonth() + 1, 0); // last day of month
  }

  console.log(startDate+'>>>>'+endDate);

  const start = startDate ? normalizeToFirstOfMonth(startDate) : null;
  const end = endDate ? normalizeToLastDayOfMonth(endDate) : null;

  console.log(start+'@@@@@@'+end);

  const inRange = (dateStr) => {
    const d = new Date(dateStr);
    if (start && d < start) return false;
    if (end && d > end) return false;
    return true;
  };

  const rawPunch = userData.cards_punchuality || [];
  const punchCards = filterByDate(rawPunch, 'opening_date', null, end);
  const avgPunchuality = computeAverage(punchCards, 'punchuality').toFixed(2);
  const punchualityBadge = getPunctualityBadge(avgPunchuality);

  const rawUtilization = userData.cards_utilization || [];
  const utilizationCards = filterByDate(rawUtilization, 'opening_date', null, end);
  const avgUtilization = computeAverage(utilizationCards, 'utilization').toFixed(2);

  const rawCreditCards = userData.credit_cards || [];
  const creditCardsFiltered = filterByDate(rawCreditCards, 'opening_date', null, end);

  const rawAllCreditCards = userData.all_credit_cards || [];
  const allCreditCardsFiltered = filterByDate(rawAllCreditCards, 'opening_date', null, end);

  const creditAgeYears = (!start && !end)
    ? userData.card_age_experience || 0
    : getCreditAgeInYears(allCreditCardsFiltered);

  const rawEnquiries = (!start && !end)
    ? userData.enquiries || []
    : filterByDate(userData.all_enquiries || [], 'enquiry_date', null, end);

  const handleDownloadPdf = async () => {
    try {
      const today = new Date().toISOString().split('T')[0]; // format: YYYY-MM-DD
      //const response = await fetch('/wp-admin/admin-ajax.php?action=generate_credit_report_pdf');
      const query = new URLSearchParams({
        action: 'generate_credit_report_pdf',
        start_date: startDate || '',     // Use selected startDate or empty
        end_date: endDate || today       // Use selected endDate or today
      }).toString();

      const response = await fetch(`/wp-admin/admin-ajax.php?${query}`);


      const blob = await response.blob();
      const url = window.URL.createObjectURL(blob);

      // Automatically trigger download
      const link = document.createElement('a');
      link.href = url;
      link.download = 'credit_report.pdf';
      link.click();
      window.URL.revokeObjectURL(url);
    } catch (error) {
      console.error('PDF download failed:', error);
    }
  };

  return (
    <div className="display-credit-report container bg-white p-4 pb-2 text-center">
      {/* ----- Date Range Pickers ----- */}
      <div className="dcrHeader">
        <div className="dcrHeaderLeft">
          <h2>Hola{window.myUserData.user_first_name ? `, ${window.myUserData.user_first_name}` : ''}</h2>
          <span>Aquí está tu puntuación de crédito</span>
        </div>
        <div className="dcrHeaderRight">
          <DateRangePicker
            user_register_date={user_register_date}
            startDate={startDate}
            endDate={endDate}
            setStartDate={setStartDate}
            setEndDate={setEndDate}
          />        
        </div>
      </div>
      <FicoScoreSummary
        punchualityBadge={punchualityBadge}
        fico_score_badge={fico_score_badge}
        ficoScore={ficoScore}
        chartUrl={chartUrl}
        handleDownloadPdf={handleDownloadPdf}
        ficoScoreDate={ficoScoreDate}
      />
      <section className="custom-history-section">
        <div className="container">
          <h2 className="text-center mb-4">Resumen de tu historial</h2>
          <hr className="border-line" />
          <div className="accordion" id="historyAccordion">
            <PaymentTimelinessSection
              avgPunchuality={avgPunchuality}
              punchCards={punchCards}
            />
            <CreditUtilizationSection
              avgUtilization={avgUtilization}
              utilizationCards={utilizationCards}
            />
            <ActiveCreditsSection creditCardsFiltered={creditCardsFiltered} />
            <CreditAgeExperienceSection creditAgeYears={creditAgeYears} />
            <RecentInquiriesSection rawEnquiries={rawEnquiries} />
            <AlertsSection alerts={userData.alerts} />
          </div>
        </div>
      </section>
    </div>
  );
}

export default CreditDashboard;
