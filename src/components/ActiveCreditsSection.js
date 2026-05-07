// ActiveCreditsSection.js
import React from 'react';
import ToggleIconSection from '../utils/ToggleIconSection';
import { formatCurrency } from '../utils/formatCurrency';

function ActiveCreditsSection({ creditCardsFiltered }) {
  // Determine color class based on the credit cards range
  let creditCardColorClass = '';
  if (creditCardsFiltered.length >= 7) {
    creditCardColorClass = 'text-success';
  } else if (creditCardsFiltered.length >= 3 && creditCardsFiltered.length <= 6) {
    creditCardColorClass = 'text-warning';
  } else if (creditCardsFiltered.length >= 0 && creditCardsFiltered.length <= 2) {
    creditCardColorClass = 'text-danger';
  }
  return (
    <div className="accordion-item">
      <h2 className="accordion-header" id="headingOne3">
        <button
          className="accordion-button collapsed d-flex justify-content-between align-items-center tab-heading"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapseOne3"
          aria-expanded="false"
          aria-controls="collapseOne3"
        >
          <p className="text-start">Créditos activos</p>
          <p className={`text-percentage ${creditCardColorClass}`}>{creditCardsFiltered.length}</p>
        </button>
      </h2>

      <div id="collapseOne3" className="accordion-collapse collapse" aria-labelledby="headingOne3" data-bs-parent="#historyAccordion">
        <div className="accordion-body">
          <div className="row text-center inside-acc flex-nowrap overflow-auto">
            <div className="col-auto px-2">
              <div className={`deficient ${creditCardsFiltered.length <= 2 ? 'active' : ''}`}>
                <p className="badge-name">Deficiente</p>
                <p>0-2</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`regular-btn ${creditCardsFiltered.length >= 3 && creditCardsFiltered.length <= 6 ? 'active' : ''}`}>
                <p className="badge-name">Regular</p>
                <p>3-6</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`bueno ${creditCardsFiltered.length >= 7 ? 'active' : ''}`}>
                <p className="badge-name">Muy Bueno</p>
                <p>7 o más</p>
              </div>
            </div>
          </div>

          {creditCardsFiltered.map((card, index) => {
            const rowId = `creditRow${index + 1}`;
            const toggleIconId = `creditToggleIcon${index + 1}`;
            const collapseId = `creditCollapse${index + 1}`;
            const calendar = card.payment_calander || {};

            return (
              <React.Fragment key={index}>
                <div className="row text-center inside-acc" id={rowId}>
                  <div className="col-auto main-cuentas">
                    <div className="cuentas">
                      <p>{card.credit_type}</p>
                    </div>
                  </div>
                  <div className="col-auto main-percent">
                    <div className="regular-percentage">
                      <p>{formatCurrency(card.current_balance, card.currency_code)}</p>
                    </div>
                  </div>
                  <ToggleIconSection toggleIconId={toggleIconId} collapseId={collapseId} />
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
  );
}

export default ActiveCreditsSection;
