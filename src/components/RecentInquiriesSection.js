// RecentInquiriesSection.js
import React from 'react';

function RecentInquiriesSection({ rawEnquiries }) {
  // Determine color class based on the enquires range
  let enquiryColorClass = '';
  if (rawEnquiries.length <= 12) {
    enquiryColorClass = 'text-success';
  } else if (rawEnquiries.length >= 13 && rawEnquiries.length <= 18) {
    enquiryColorClass = 'text-warning';
  } else if (rawEnquiries.length >= 19) {
    enquiryColorClass = 'text-danger';
  }
  return (
    <div className="accordion-item">
      <h2 className="accordion-header" id="headingOne5">
        <button
          className="accordion-button collapsed d-flex justify-content-between align-items-center tab-heading"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapseOne5"
          aria-expanded="false"
          aria-controls="collapseOne5"
        >
          <p className="text-start">Consultas recientes</p>
          <p className={`text-percentage ${enquiryColorClass}`}>{rawEnquiries.length}</p>
        </button>
      </h2>

      <div
        id="collapseOne5"
        className="accordion-collapse collapse"
        aria-labelledby="headingOne5"
        data-bs-parent="#historyAccordion"
      >
        <div className="accordion-body">
          <div className="row text-center inside-acc flex-nowrap overflow-auto">
            <div className="col-auto px-2">
              <div className={`deficient ${rawEnquiries.length >= 19 ? 'active' : ''}`}>
                <p className="badge-name">Deficiente</p>
                <p>19 o más</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`regular-btn ${rawEnquiries.length >= 13 && rawEnquiries.length <= 18 ? 'active' : ''}`}>
                <p className="badge-name">Regular</p>
                <p>13-18</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`bueno ${rawEnquiries.length <= 12 ? 'active' : ''}`}>
                <p className="badge-name">Muy Bueno</p>
                <p>0-12</p>
              </div>
            </div>
          </div>

          {rawEnquiries.map((card, index) => {
            const rowId = `inquiryRow${index + 1}`;
            return (
              <React.Fragment key={index}>
                <div className="row text-center inside-acc" id={rowId}>
                  <div className="col-auto main-cuentas">
                    <div className="cuentas">
                      <p>{card.company_name}</p>
                    </div>
                  </div>
                  <div className="col-auto main-percent">
                    <div className="regular-percentage">
                      <p>{card.enquiry_date}</p>
                    </div>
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

export default RecentInquiriesSection;
