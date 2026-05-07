// CreditUtilizationSection.js
import React from 'react';
import ToggleIconSection from '../utils/ToggleIconSection';
import { formatCurrency } from '../utils/formatCurrency';

function CreditUtilizationSection({ avgUtilization, utilizationCards }) {
  // Determine color class based on the credit cards utilization range
  let creditUtilizationColorClass = '';
  if (avgUtilization >= 0 && avgUtilization <= 30) {
    creditUtilizationColorClass = 'text-success';
  } else if (avgUtilization >= 31 && avgUtilization <= 50) {
    creditUtilizationColorClass = 'text-warning';
  } else if (avgUtilization >= 51) {
    creditUtilizationColorClass = 'text-danger';
  }

  return (
    <div className="accordion-item">
      <h2 className="accordion-header" id="headingOne2">
        <button
          className="accordion-button collapsed d-flex justify-content-between align-items-center tab-heading"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapseOne2"
          aria-expanded="false"
          aria-controls="collapseOne2"
        >
          <p className="text-start">Uso de los créditos</p>
          <p className={`text-percentage ${creditUtilizationColorClass}`}>{avgUtilization || 0}%</p>
        </button>
      </h2>

      <div id="collapseOne2" className="accordion-collapse collapse" aria-labelledby="headingOne2" data-bs-parent="#historyAccordion">
        <div className="accordion-body">
          <div className="row text-center inside-acc flex-nowrap overflow-auto">
            <div className="col-auto px-2">
              <div className={`deficient ${avgUtilization >= 51 ? 'active' : ''}`}>
                <p className="badge-name">Deficiente</p>
                <p>51-100%</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`regular-btn ${avgUtilization >= 31 && avgUtilization <= 50 ? 'active' : ''}`}>
                <p className="badge-name">Regular</p>
                <p>31-50%</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`bueno ${avgUtilization >= 0 && avgUtilization <= 30 ? 'active' : ''}`}>
                <p className="badge-name">Muy Bueno</p>
                <p>0-30%</p>
              </div>
            </div>
          </div>

          {Array.isArray(utilizationCards) && utilizationCards.length > 0 && (
            <div className="accordion mt-4" id="secondNestedAccordion2">
              <div className="accordion-item">
                <h2 className="accordion-header" id="secondNestedHeadingOne2">
                  <button
                    className="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#secondNestedCollapseOne2"
                    aria-expanded="false"
                    aria-controls="secondNestedCollapseOne2"
                  >
                    <p>Cuentas activas: <span>{utilizationCards.length}</span></p>
                  </button>
                </h2>

                <div id="secondNestedCollapseOne2" className="accordion-collapse collapse" aria-labelledby="secondNestedHeadingOne2" data-bs-parent="#secondNestedAccordion2">
                  <div className="accordion-body">
                    {utilizationCards.map((card, index) => {
                      const rowId = `utilRow${index + 1}`;
                      const toggleIconId = `utilizationToggleIcon${index + 1}`;
                      const collapseId = `utilizationCollapse${index + 1}`;
                      const calendar = card.payment_calander || {};

                      return (
                        <React.Fragment key={index}>
                          <div className="row text-center inside-acc" id={rowId}>
                            <div className="col-auto main-cuentas">
                              <div className="cuentas">
                                <p>{card.organization.replace(/\/ ?BC$/i, '').trim()}</p>
                              </div>
                            </div>
                            <div className="col-auto main-percent">
                              <div className="regular-percentage">
                                <p
                                  className={
                                    card.utilization >= 0 && card.utilization <= 30
                                      ? 'text-success'
                                      : card.utilization >= 31 && card.utilization <= 50
                                      ? 'text-warning'
                                      : 'text-danger'
                                  }
                                >
                                  {card.utilization}
                                </p>
                              </div>
                            </div>
                            <ToggleIconSection
                              toggleIconId={toggleIconId}
                              collapseId={collapseId}
                            />
                          </div>

                          <div className="collapse" id={collapseId} aria-labelledby={toggleIconId} data-bs-parent={`#${rowId}`}>
                            <div className="card card-body p-2 muybueno-content">
                              <table>
                                <tbody>
                                  <tr>
                                    <td>Institución financiera</td>
                                    <td>{card.organization}</td>
                                  </tr>
                                  <tr>
                                    <td>Tipo de crédito</td>
                                    <td>{card.credit_type}</td>
                                  </tr>
                                  <tr>
                                    <td>Fecha de apertura</td>
                                    <td>{card.opening_date}</td>
                                  </tr>
                                  <tr>
                                    <td>Estado</td>
                                    <td>{card.status}</td>
                                  </tr>
                                  <tr>
                                    <td>Límite de crédito</td>
                                    <td>{formatCurrency(card.credit_limit, card.currency_code)}</td>
                                  </tr>
                                  <tr>
                                    <td>Saldo actual</td>
                                    <td>{formatCurrency(card.current_balance, card.currency_code)}</td>
                                  </tr>
                                  <tr>
                                    <td>% Pagos a tiempo</td>
                                    <td>{card.on_time_payments}</td>
                                  </tr>
                                  <tr>
                                    <td>Calendario de pagos</td>
                                    <td>
                                      <div className="grid grid-cols-5 gap-4 p-4">
                                        {Object.entries(calendar).map(([month, status]) => {
                                          let bgColor = 'white';
                                          let borderColor = '#ccc';

                                          if (status === 'on_time') {
                                            bgColor = '#22c55e';
                                            borderColor = '#16a34a';
                                          } else if (status === 'late') {
                                            bgColor = '#ef4444';
                                            borderColor = '#b91c1c';
                                          }

                                          return (
                                            <div key={month} className="text-center">
                                              <div
                                                title={`${month}: ${status}`}
                                                style={{
                                                  width: '20px',
                                                  height: '20px',
                                                  backgroundColor: bgColor,
                                                  border: `2px solid ${borderColor}`,
                                                  borderRadius: '4px',
                                                  margin: '0 auto',
                                                  boxSizing: 'border-box',
                                                }}
                                              />
                                              <div style={{ fontSize: '12px', marginTop: '6px' }}>{month}</div>
                                            </div>
                                          );
                                        })}
                                      </div>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </div>
                          </div>
                        </React.Fragment>
                      );
                    })}
                  </div>
                </div>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}

export default CreditUtilizationSection;
