<?php

/**
 * Plugin Name: My Credit History
 * Description: Adds a Credit Report section to the user dashboard with API configuration and cron jobs.
 * Version: 1.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

class MyCreditHistoryPlugin
{
  public function __construct()
  {
    add_action('admin_menu', [$this, 'add_admin_sidebar_menu']);
    add_action('admin_init', [$this, 'register_settings']);
    add_action('init', [$this, 'add_account_endpoint']);
    add_filter('woocommerce_account_menu_items', [$this, 'add_account_tab']);
    add_action('woocommerce_account_credit-report_endpoint', [$this, 'render_credit_report_tab']);
    add_action('woocommerce_account_my-fico-chart_endpoint', [$this, 'render_fico_chart_tab']);

    register_activation_hook(__FILE__, [$this, 'setup_cron_jobs']);
    register_deactivation_hook(__FILE__, [$this, 'remove_cron_jobs']);
    add_action('my_credit_history_monthly_event', [$this, 'run_monthly_task']);
    add_action('my_credit_history_quarterly_event', [$this, 'run_quarterly_task']);
  }

  public function add_admin_sidebar_menu()
  {
    add_menu_page(
      'My Credit History',
      'My Credit History',
      'manage_options',
      'my-credit-history',
      [$this, 'settings_page'],
      'dashicons-chart-line',
      56
    );
  }

  public function register_settings()
  {
    register_setting('my_credit_history_settings', 'my_credit_history_api_endpoint');
    register_setting('my_credit_history_settings', 'my_credit_history_api_key');
  }

  public function settings_page()
  {
?>
    <div class="wrap">
      <h1>My Credit History - API Settings</h1>
      <form method="post" action="options.php">
        <?php settings_fields('my_credit_history_settings'); ?>
        <table class="form-table">
          <tr>
            <th scope="row">API Endpoint</th>
            <td><input type="text" name="my_credit_history_api_endpoint" value="<?php echo esc_attr(get_option('my_credit_history_api_endpoint')); ?>" class="regular-text" /></td>
          </tr>
          <tr>
            <th scope="row">API Key</th>
            <td><input type="text" name="my_credit_history_api_key" value="<?php echo esc_attr(get_option('my_credit_history_api_key')); ?>" class="regular-text" /></td>
          </tr>
        </table>
        <?php submit_button(); ?>
      </form>
    </div>
  <?php
  }

  public function add_account_endpoint()
  {
    add_rewrite_endpoint('credit-report', EP_ROOT | EP_PAGES);
    add_rewrite_endpoint('my-fico-chart', EP_ROOT | EP_PAGES); // ✅ new link
  }

  public function add_account_tab($items)
  {
    $items['credit-report'] = 'Informe de crédito';
    //$items['my-fico-chart'] = 'My FICO Chart'; // ✅ Add this line
    return $items;
  }

  public function render_credit_report_tab()
  {
    /*echo '<h2>My Credit History</h2>';
        echo '<p>Your credit report will be shown here.</p>';
        $current_user_id = get_current_user_id();
        echo 'Your user ID is: ' . $current_user_id;*/

    echo '<div id="credit-react-root"></div>';
    // And enqueue our script if inside a shortcode:
    wp_enqueue_script('my-credit-react');
  }

  public function render_fico_chart_tab()
  {
    /*echo '<h2>My Credit History</h2>';
        echo '<p>Your credit report will be shown here.</p>';
        $current_user_id = get_current_user_id();
        echo 'Your user ID is: ' . $current_user_id;*/

    echo '<div id="credit-fico-chart-react-root"></div>';
    // And enqueue our script if inside a shortcode:
    wp_enqueue_script('my-credit-react');
  }

  public function setup_cron_jobs()
  {
    if (!wp_next_scheduled('my_credit_history_monthly_event')) {
      wp_schedule_event(time(), 'monthly', 'my_credit_history_monthly_event');
    }
    if (!wp_next_scheduled('my_credit_history_quarterly_event')) {
      wp_schedule_event(time(), 'quarterly', 'my_credit_history_quarterly_event');
    }
  }

  public function remove_cron_jobs()
  {
    wp_clear_scheduled_hook('my_credit_history_monthly_event');
    wp_clear_scheduled_hook('my_credit_history_quarterly_event');
  }

  public function run_monthly_task()
  {
    error_log('[My Credit History] Monthly cron triggered.');
  }

  public function run_quarterly_task()
  {
    error_log('[My Credit History] Quarterly cron triggered.');
  }
}

new MyCreditHistoryPlugin();

add_filter('cron_schedules', function ($schedules) {
  $schedules['monthly'] = ['interval' => 30 * DAY_IN_SECONDS, 'display' => 'Monthly'];
  $schedules['quarterly'] = ['interval' => 90 * DAY_IN_SECONDS, 'display' => 'Quarterly'];
  return $schedules;
});

add_action('wp_enqueue_scripts', 'my_credit_enqueue_assets');
function my_credit_enqueue_assets()
{
  //if (is_account_page()) {
  if (strpos($_SERVER['REQUEST_URI'], 'credit-report') !== false || strpos($_SERVER['REQUEST_URI'], 'my-fico-chart') !== false) {
    wp_enqueue_style('my-credit-style', plugin_dir_url(__FILE__) . 'assets/style.css', [], time());
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css');
    wp_enqueue_script('my-credit-script', plugin_dir_url(__FILE__) . 'assets/script.js', [], '1.0', true);
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), null, true);
  }
}


add_action('wp_enqueue_scripts', function () {
  // Redirect non-logged-in users to home
  if (!is_user_logged_in() && is_page('credit-report')) {
    wp_redirect(home_url());
    exit;
  }

  // Ensure WordPress’s React & ReactDOM
  wp_enqueue_script('wp-element');

  // Your compiled bundle
  wp_enqueue_script(
    'my-credit-react',
    plugin_dir_url(__FILE__) . 'build/index.js',
    ['wp-element'],
    filemtime(plugin_dir_path(__FILE__) . 'build/index.js'),
    true
  );

  $user_id = get_current_user_id();
  $user_data = get_user_meta($user_id, 'growfi_credit_report', true);

  //if (empty($user_data)) {
  //getUserData($user_id);
  //}

  /*echo '<pre>';
  print_r(json_decode($user_data, true));
  exit;*/

  $user = get_userdata($user_id);
  $user_registered_date = date('Y-m-d', strtotime($user->user_registered));


  $fico_score = get_user_meta($user_id, 'fico_score', true);
  $score_generate_date = get_user_meta($user_id, 'score_generate_date', true);

  $format_score_date = formatDateSpanish($score_generate_date);

  $ficoscore_report = get_user_meta($user_id, 'ficoscore_months_report', true);
  $fico_score_months_report = json_decode($ficoscore_report);

  $first_name = get_user_meta($user_id, 'first_name', true);

  if ($fico_score >= 0 && $fico_score <= 579) {
    $fico_score_badge = 'Malo';
  } elseif ($fico_score >= 580 && $fico_score <= 669) {
    $fico_score_badge = 'Razonable';
  } elseif ($fico_score >= 670 && $fico_score <= 739) {
    $fico_score_badge = 'Bueno';
  } elseif ($fico_score >= 740 && $fico_score <= 799) {
    $fico_score_badge = 'Muy bueno';
  } elseif ($fico_score >= 800) {
    $fico_score_badge = 'Excelente';
  }

  wp_localize_script('my-credit-react', 'myUserData', [
    'user_data' => json_decode($user_data),
    'fico_score' => $fico_score,
    'chart_url' => esc_url(wc_get_account_endpoint_url('my-fico-chart')),
    'credit_report_url' => esc_url(wc_get_account_endpoint_url('credit-report')),
    'format_score_date' => $format_score_date,
    'fico_score_months_report' => $fico_score_months_report,
    'user_first_name' => $first_name,
    'user_registered_date' => $user_registered_date,
    'fico_score_badge' => $fico_score_badge
  ]);
});

function getUserData($user_id)
{
  $api_url = get_option('my_credit_history_api_endpoint');
  $api_key = get_option('my_credit_history_api_key');

  $user_data = array(
    'apellidoPaterno' => 'SESENTAYDOS',
    'apellidoMaterno' => 'PRUEBA',
    'primerNombre' => 'JUAN',
    'fechaNacimiento' => '1965-08-09',
    'RFC' => 'SEPJ650809JG1',
    'nacionalidad' => 'MX',
    'domicilio' => array(
      'direccion' => 'PASADISO ENCONTRADO 58',
      'coloniaPoblacion' => 'MONTEVIDEO',
      'delegacionMunicipio' => 'GUSTAVO A MADERO',
      'ciudad' => 'CIUDAD DE MÉXICO',
      'estado' => 'CDMX',
      'CP' => '07730'
    )
  );

  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => $api_url . '/rccficoscore',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($user_data),
    CURLOPT_HTTPHEADER => array(
      'x-api-key: ' . $api_key,
      'Content-Type: application/json',
      'Accept: application/json'
    ),
  ));

  $response = curl_exec($curl);

  curl_close($curl);
  echo $response;

  //echo '>>>>';
  exit;
  $user = get_userdata($user_id);

  if (!$user) {
    return null;
  }

  return [
    'ID'       => $user->ID,
    'name'     => $user->display_name,
    'email'    => $user->user_email,
    'role'     => $user->roles[0] ?? 'none',
  ];
}


add_action('wp_ajax_generate_credit_report_pdf', 'generate_credit_report_pdf');
add_action('wp_ajax_nopriv_generate_credit_report_pdf', 'generate_credit_report_pdf');

function generate_credit_report_pdf()
{

  //echo '<pre>';
  //print_r($_REQUEST);



  $user_id = get_current_user_id();
  $user_data = get_user_meta($user_id, 'growfi_credit_report', true);

  //echo '<pre>';
  //print_r(json_decode($user_data));
  $array_json_data = json_decode($user_data, true);
  //exit;
  //if (empty($user_data)) {

  //getUserData($user_id);
  //}

  $fico_score = get_user_meta($user_id, 'fico_score', true);
  $score_generate_date = get_user_meta($user_id, 'score_generate_date', true);

  $format_score_date = formatDateSpanish($score_generate_date);

  //echo $fico_score;
  //exit;
  /*echo '<pre>';
  print_r($_REQUEST);
  exit;*/

  if (!empty($_REQUEST['start_date'])) {

    // Filtered Punctuality Data
    $filteredPunchualityCards = filterCardsByDate($array_json_data['cards_punchuality'], $_REQUEST['start_date'], $_REQUEST['end_date']);
    $array_json_data['cards_punchuality'] = $filteredPunchualityCards;
    
  
    $total_puchuality = 0;
    foreach ($filteredPunchualityCards as $puchuality) {
      $total_puchuality = $total_puchuality+str_replace('%', '', $puchuality['punchuality']);
    }
    //$average_punchuality = $total_puchuality/count($filteredPunchualityCards);
    $filteredCount = count($filteredPunchualityCards);
    $average_punchuality = $filteredCount > 0 ? $total_puchuality / $filteredCount : 0;

    $array_json_data['average_punchuality'] = $average_punchuality.'%';


    // Filtered Utilization Data
    $filteredUtilizationCards = filterCardsByDate($array_json_data['cards_utilization'], $_REQUEST['start_date'], $_REQUEST['end_date']);
    $array_json_data['cards_utilization'] = $filteredUtilizationCards;
    

    $total_utilization = 0;
    foreach ($filteredUtilizationCards as $utilization) {
      $total_utilization = $total_utilization+str_replace('%', '', $utilization['utilization']);
    }

    $filteredUtiliozationCount = count($filteredUtilizationCards);
    $average_utilization = $filteredUtiliozationCount > 0 ? $total_utilization / $filteredUtiliozationCount : 0;
    $array_json_data['average_card_utilization'] = $average_utilization.'%';

    // Filtered Credit Cards Data
    $filteredCreditCards = filterCardsByDate($array_json_data['credit_cards'], $_REQUEST['start_date'], $_REQUEST['end_date']);
    $array_json_data['credit_cards'] = $filteredCreditCards;

    $array_json_data['total_active_cards'] = count($filteredCreditCards);

    // Filtered Enquiries Data
    $filterEnquiresData = filterEnquiriesByDate($array_json_data['all_enquiries'], $_REQUEST['start_date'], $_REQUEST['end_date']);
    $array_json_data['enquiries'] = $filterEnquiresData;
    $array_json_data['total_consultants'] = count($filterEnquiresData);

    // Filter Credit Age Experience
    $credit_age_experience = calculateCreditAgeExperience($array_json_data['all_credit_cards'], $_REQUEST['start_date'], $_REQUEST['end_date']);
    $array_json_data['card_age_experience'] = $credit_age_experience;
  }
  //exit;

  require_once __DIR__ . '/dompdf/autoload.inc.php';

  $dompdf = new Dompdf\Dompdf();
  $dompdf->set_option('isHtml5ParserEnabled', true);
  $dompdf->set_option('isRemoteEnabled', true);

  ob_start();
  ?>
  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <title>Informe de crédito</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        margin: 0;
        padding: 0;
      }

      .container {
        width: 100%;
        padding: 20px;
      }

      .center {
        text-align: center;
      }

      .score-circle {
        margin: -60px auto;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        /* background: linear-gradient(to right, red, orange, yellow, green); */
        background: url('<?php echo plugins_url('fico-score.png', __FILE__); ?>') no-repeat center center;
        /* display: flex;
        align-items: center;
        justify-content: center; */
        padding-top: 100px;
        color: #000;
        font-size: 24px;
        font-weight: bold;
      }

      .updated-date {
        color: green;
        font-size: 12px;
      }

      .section-title {
        /* background: #e6f0ff; */
        font-weight: bold;
        padding: 10px;
        margin-top: 30px;
        text-align: center;
      }

      .main-section {
        border: 1px solid #ddd;
        border-radius: 10px;
        margin-top: 20px;
      }

      /* inside resumen box */
      .section-title-puntualidad {
        background: #e6f0ff;
        padding: 10px;
        border-top-right-radius: 10px;
        border-top-left-radius: 10px;
      }

      .puntual-number {
        float: right;
        margin-top: -15px;
      }

      .cuentas-active {
        background: #e6f0ff;
        padding: 10px;
        border-top-right-radius: 10px;
        border-top-left-radius: 10px;
      }

      .socied-number {
        float: right;
        margin-top: -20px;
        font-weight: 400;
      }

      .subsection-title {
        /* background: #f5f5f5; */
        padding: 10px;
        font-weight: bold;
        /* margin-top: 10px; */
      }

      .payment-number-box {
        margin-top: 10px;
      }

      .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        padding: 10px;
      }

      .table td,
      .table th {
        border: 1px solid #ccc;
        padding: 6px;
      }

      .badge-regular {
        display: inline-block;
        padding: 3px 8px;
        color: #fff;
        background: orange;
        border-radius: 4px;
        font-size: 10px;
      }

      .badge-bad {
        display: inline-block;
        padding: 3px 8px;
        color: #fff;
        background: red;
        border-radius: 4px;
        font-size: 10px;
      }

      .badge-good {
        display: inline-block;
        padding: 3px 8px;
        color: #fff;
        background: green;
        border-radius: 4px;
        font-size: 10px;
      }

      .badge {
        display: inline-block;
        /* padding: 3px 8px; */
        color: #fff;
        background: orange;
        border-radius: 4px;
        font-size: 10px;
        margin-bottom: 10px;
      }

      .badge.good {
        background: green;
        width: 20px;
        height: 20px;

      }

      .badge.bad {
        background: red;
        width: 20px;
        height: 20px;
      }

      .footer-note {
        margin-top: 20px;
        font-size: 10px;
      }

      .btn {
        background: #00c851;
        color: white;
        padding: 8px 16px;
        border-radius: 4px;
        text-align: center;
        display: inline-block;
        margin-top: 10px;
        font-size: 12px;
      }

      .punct-border tr td {
        border: none !important;
        text-align: center;
      }

      .social-popular-below-box tr td {
        width: 50%;
        padding: 10px;
      }

      .main-activas {
        border: 1px solid #ddd;
        border-radius: 10px;
        margin: 20px 20px;
        padding: 0px !important;
      }

      .table tr td {
        font-weight: 400 !important;
      }

      .socied-title {
        font-weight: 400;
        margin: 4px 0px;
      }

      .pay-month {
        display: inline-block;
        text-align: center;
      }
    </style>
  </head>

  <body>
    <?php $average_punchuality = (float)str_replace('%', '', $array_json_data['average_punchuality']);
    /*if ($average_punchuality >= 0 && $average_punchuality <= 96) {
      $punchuality_badge = 'DEFICIENTE';
    } elseif ($average_punchuality >= 97 && $average_punchuality <= 98) {
      $punchuality_badge = 'REGULAR';
    } elseif ($average_punchuality >= 99) {
      $punchuality_badge = 'MUY BUENO';
    }*/

    if ($fico_score >= 0 && $fico_score <= 579) {
      $fico_score_badge = 'Malo';
    } elseif ($fico_score >= 580 && $fico_score <= 669) {
      $fico_score_badge = 'Razonable';
    } elseif ($fico_score >= 670 && $fico_score <= 739) {
      $fico_score_badge = 'Bueno';
    } elseif ($fico_score >= 740 && $fico_score <= 799) {
      $fico_score_badge = 'Muy bueno';
    } elseif ($fico_score >= 800) {
      $fico_score_badge = 'Excelente';
    }

    ?>
    <div class="container">
      <div class="center">
        <div style="margin-bottom: -60px;">
        <h2><?php echo $fico_score_badge; ?></h2>
        </div>
        <div class="score-circle"><p style="font-size: 14px;">Puntuación total</p><?php echo $fico_score; ?></div>
        <div class="center">
          <span style="color:red; font-size: 18px; margin-right: 10px;">456</span> &nbsp; to &nbsp;
          <span style="color:green; font-size: 18px; margin-left: 10px;">900</span>
        </div>
        <p class="updated-date">Actualizado: <?php echo $format_score_date; ?></p>
      </div>

      <!-- Main Section -->
      <div class="section-title">Resumen de tu historial</div>

      <!-- Puntualidad Section -->
      <div class="main-section">

        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Puntualidad
          </div>
          <div class="puntual-number" <?php if ($average_punchuality >= 0 && $average_punchuality <= 96) { echo 'style = "color:red;"'; } elseif ($average_punchuality >= 97 && $average_punchuality <= 98) { echo 'style = "color:orange;"'; } elseif ($average_punchuality >= 99) { echo 'style = "color:green;"'; } ?>>
            <?php echo $array_json_data['average_punchuality']; ?>
          </div>
        </div>
        <table class="table punct-border">
          <tr>
            <?php if ($average_punchuality >= 0 && $average_punchuality <= 96) { ?>
              <td class="center"><span class="badge-bad">Deficiente</span></td>
            <?php } else { ?>
              <td>Deficiente</td>
            <?php } ?>
            <?php if ($average_punchuality >= 97 && $average_punchuality <= 98) { ?>
              <td class="center"><span class="badge-regular">Regular</span></td>
            <?php } else { ?>
              <td>Regular</td>
            <?php } ?>
            <?php if ($average_punchuality >= 99) { ?>
              <td class="center"><span class="badge-good">Muy Bueno</span></td>
            <?php } else { ?>
              <td>Muy Bueno</td>
            <?php } ?>
          </tr>
          <tr>
            <?php if ($average_punchuality >= 0 && $average_punchuality <= 96) { ?>
              <td class="center">0-96%</td>
            <?php } else { ?>
              <td>0-96%</td>
            <?php } ?>
            <?php if ($average_punchuality >= 97 && $average_punchuality <= 98) { ?>
              <td class="center">97-98%</td>
            <?php } else { ?>
              <td>97-98%</td>
            <?php } ?>
            <?php if ($average_punchuality >= 99) { ?>
              <td class="center">99% o más</td>
            <?php } else { ?>
              <td>99% o más</td>
            <?php } ?>
          </tr>
        </table>

        <!-- Nested: Cuentas activas -->
        <div class="subsection-title main-activas">
          <div class="cuentas-active">Cuentas activas: <?php echo $array_json_data['total_active_cards'] ?></div>
          <?php foreach ($array_json_data['cards_punchuality'] as $key => $card_punchuality) {
            $card_punchuality_percentage = (float)str_replace('%', '', $card_punchuality['punchuality']);
          ?>
            <!-- Nested: Financiera 1 -->
            <div class="subsection-title">
              <div class="popular">
                <div class="socied-title"><?php echo $card_punchuality['organization']; ?></div>
                <div class="socied-number" <?php if ($card_punchuality_percentage >= 0 && $card_punchuality_percentage <= 96) { echo 'style = "color:red;"'; } elseif ($card_punchuality_percentage >= 97 && $card_punchuality_percentage <= 98) { echo 'style = "color:orange;"'; } elseif ($card_punchuality_percentage >= 99) { echo 'style = "color:green;"'; } ?>><?php echo $card_punchuality['punchuality']; ?></div>
              </div>
              <table class="table social-popular-below-box">
                <tr>
                  <td>Institución financiera</td>
                  <td><?php echo $card_punchuality['organization']; ?></td>
                </tr>
                <tr>
                  <td>Tipo de crédito</td>
                  <td><?php echo $card_punchuality['credit_type']; ?></td>
                </tr>
                <tr>
                  <td>Fecha de apertura</td>
                  <td><?php echo $card_punchuality['opening_date']; ?></td>
                </tr>
                <tr>
                  <td>Estado</td>
                  <td>Activa</td>
                </tr>
                <tr>
                  <td>Límite de crédito</td>
                  <td><?php echo formatCurrencyFromCountry($card_punchuality['credit_limit'], $card_punchuality['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>Saldo actual</td>
                  <td><?php echo formatCurrencyFromCountry($card_punchuality['current_balance'], $card_punchuality['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>% Pagos a tiempo</td>
                  <td><?php echo $card_punchuality['on_time_payments']; ?></td>
                </tr>
                <tr>
                  <td>Calendario de pagos</td>
                  <td>
                    <div class="payment-number-box" style="text-align: center;">
                      <?php
                      $counter = 0;
                      foreach ($card_punchuality['payment_calander'] as $payment_month => $payment_calander) {
                        $counter++;
                        $payment_type = '';
                        if ($payment_calander == 'on_time') {
                          $payment_type = 'good';
                        } elseif ($payment_calander == 'late') {
                          $payment_type = 'bad';
                        }
                      ?>
                        <div style="text-align: center; float: left; padding: 0 5px 5px;">
                          <div>
                            <span class="badge <?php echo $payment_type; ?>"></span>
                          </div>
                          <div class="pay-month">
                            <?php echo $payment_month; ?>
                          </div>
                        </div>

                        <?php
                        // Add a clear:both after every 5th item
                        if ($counter % 5 == 0) {
                          echo '<div style="clear: both;"></div>';
                        }
                        ?>
                      <?php } ?>
                      <div style="clear: both;"></div>
                    </div>
                  </td>
                </tr>
              </table>
            </div>
          <?php } ?>
        </div>
        <!-- </div> -->
      </div>
      <!-- Credit utilization Section -->
      <div class="main-section">
        <?php $card_utilization = (float)str_replace('%', '', $array_json_data['average_card_utilization']); ?>
        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Uso de los créditos
          </div>
          <div class="puntual-number" <?php if ($card_utilization >= 51) { echo 'style = "color:red;"'; } elseif ($card_utilization >= 31 && $card_utilization <= 50) { echo 'style = "color:orange;"'; } elseif ($card_utilization >= 0 && $card_utilization <= 30) { echo 'style = "color:green;"'; } ?>>
            <?php echo $array_json_data['average_card_utilization']; ?>
          </div>
        </div>
        <table class="table punct-border">
          <tr>
            <?php if ($card_utilization >= 51) { ?>
              <td class="center"><span class="badge-bad">Deficiente</span></td>
            <?php } else { ?>
              <td>Deficiente</td>
            <?php } ?>

            <?php if ($card_utilization >= 31 && $card_utilization <= 50) { ?>
              <td class="center"><span class="badge-regular">Regular</span></td>
            <?php } else { ?>
              <td>Regular</td>
            <?php } ?>
            <?php if ($card_utilization >= 0 && $card_utilization <= 30) { ?>
              <td class="center"><span class="badge-good">Muy Bueno</span></td>
            <?php } else { ?>
              <td>Muy Bueno</td>
            <?php } ?>
          </tr>
          <tr>
            <?php if ($card_utilization >= 51) { ?>
              <td class="center">51-100%</td>
            <?php } else { ?>
              <td>51-100%</td>
            <?php } ?>
            <?php if ($card_utilization >= 31 && $card_utilization <= 50) { ?>
              <td class="center">31-50%</td>
            <?php } else { ?>
              <td>31-50%</td>
            <?php } ?>
            <?php if ($card_utilization >= 0 && $card_utilization <= 30) { ?>
              <td class="center">0-30%</td>
            <?php } else { ?>
              <td>0-30%</td>
            <?php } ?>
          </tr>
        </table>

        <!-- Nested: Cuentas activas -->
        <div class="subsection-title main-activas">
          <div class="cuentas-active">Cuentas activas: <?php echo $array_json_data['total_active_cards'] ?></div>
          <?php foreach ($array_json_data['cards_utilization'] as $key => $card_utilization) {
            $card_utilization_percentage = (float)str_replace('%', '', $card_utilization['utilization']);
          ?>
            <!-- Nested: Financiera 1 -->
            <div class="subsection-title">
              <div class="popular">
                <div class="socied-title"><?php echo $card_utilization['organization']; ?></div>
                <div class="socied-number" <?php if ($card_utilization_percentage >= 51) { echo 'style = "color:red;"'; } elseif ($card_utilization_percentage >= 31 && $card_utilization_percentage <= 50) { echo 'style = "color:orange;"'; } elseif ($card_utilization_percentage >= 0 && $card_utilization_percentage <= 30) { echo 'style = "color:green;"'; } ?>><?php echo $card_utilization['utilization']; ?></div>
              </div>
              <table class="table social-popular-below-box">
                <tr>
                  <td>Institución financiera</td>
                  <td><?php echo $card_utilization['organization']; ?></td>
                </tr>
                <tr>
                  <td>Tipo de crédito</td>
                  <td><?php echo $card_utilization['credit_type']; ?></td>
                </tr>
                <tr>
                  <td>Fecha de apertura</td>
                  <td><?php echo $card_utilization['opening_date']; ?></td>
                </tr>
                <tr>
                  <td>Estado</td>
                  <td>Activa</td>
                </tr>
                <tr>
                  <td>Límite de crédito</td>
                  <td><?php echo formatCurrencyFromCountry($card_utilization['credit_limit'], $card_utilization['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>Saldo actual</td>
                  <td><?php echo formatCurrencyFromCountry($card_utilization['current_balance'], $card_utilization['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>% Pagos a tiempo</td>
                  <td><?php echo $card_utilization['on_time_payments']; ?></td>
                </tr>
                <tr>
                  <td>Calendario de pagos</td>
                  <td>
                    <div class="payment-number-box" style="text-align: center;">
                      <?php
                      $counter = 0;
                      foreach ($card_utilization['payment_calander'] as $payment_month => $payment_calander) {
                        $counter++;
                        $payment_type = '';
                        if ($payment_calander == 'on_time') {
                          $payment_type = 'good';
                        } elseif ($payment_calander == 'late') {
                          $payment_type = 'bad';
                        }
                      ?>
                        <div style="text-align: center; float: left; padding: 0 5px 5px;">
                          <div>
                            <span class="badge <?php echo $payment_type; ?>"></span>
                          </div>
                          <div class="pay-month">
                            <?php echo $payment_month; ?>
                          </div>
                        </div>

                        <?php
                        // Add a clear:both after every 5th item
                        if ($counter % 5 == 0) {
                          echo '<div style="clear: both;"></div>';
                        }
                        ?>
                      <?php } ?>
                      <div style="clear: both;"></div>
                    </div>
                  </td>
                </tr>
              </table>
            </div>
          <?php } ?>
        </div>
        <!-- </div> -->
      </div>
      <!-- Active Credits Section -->
      <div class="main-section">

        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Créditos activos
          </div>
          <div class="puntual-number" <?php if ($array_json_data['total_active_cards'] >= 0 && $array_json_data['total_active_cards'] <= 2) { echo 'style = "color:red;"'; } elseif ($array_json_data['total_active_cards'] >= 3 && $array_json_data['total_active_cards'] <= 6) { echo 'style = "color:orange;"'; } elseif ($array_json_data['total_active_cards'] >= 7) { echo 'style = "color:green;"'; } ?>>
            <?php echo $array_json_data['total_active_cards']; ?>
          </div>
        </div>
        <table class="table punct-border">
          <tr>

            <?php if ($array_json_data['total_active_cards'] >= 0 && $array_json_data['total_active_cards'] <= 2) { ?>
              <td class="center"><span class="badge-bad">Deficiente</span></td>
            <?php } else { ?>
              <td>Deficiente</td>
            <?php } ?>

            <?php if ($array_json_data['total_active_cards'] >= 3 && $array_json_data['total_active_cards'] <= 6) { ?>
              <td class="center"><span class="badge-regular">Regular</span></td>
            <?php } else { ?>
              <td>Regular</td>
            <?php } ?>
            <?php if ($array_json_data['total_active_cards'] >= 7) { ?>
              <td class="center"><span class="badge-good">Muy Bueno</span></td>
            <?php } else { ?>
              <td>Muy Bueno</td>
            <?php } ?>
          </tr>
          <tr>
            <?php if ($array_json_data['total_active_cards'] >= 0 && $array_json_data['total_active_cards'] <= 2) { ?>
              <td class="center">0-2</td>
            <?php } else { ?>
              <td>0-2</td>
            <?php } ?>
            <?php if ($array_json_data['total_active_cards'] >= 3 && $array_json_data['total_active_cards'] <= 6) { ?>
              <td class="center">3-6</td>
            <?php } else { ?>
              <td>3-6</td>
            <?php } ?>
            <?php if ($array_json_data['total_active_cards'] >= 7) { ?>
              <td class="center">7 o más</td>
            <?php } else { ?>
              <td>7 o más</td>
            <?php } ?>
          </tr>
        </table>

        <!-- Nested: Cuentas activas -->
        <div class="subsection-title main-activas">
          <?php foreach ($array_json_data['credit_cards'] as $key => $credit_card) { ?>
            <!-- Nested: Financiera 1 -->
            <div class="subsection-title">
              <div class="popular">
                <div class="socied-title"><?php echo $credit_card['organization']; ?></div>
                <div class="socied-number"><?php echo formatCurrencyFromCountry($credit_card['current_balance'], $credit_card['currency_code']); ?></div>
              </div>
              <table class="table social-popular-below-box">
                <tr>
                  <td>Institución financiera</td>
                  <td><?php echo $credit_card['organization']; ?></td>
                </tr>
                <tr>
                  <td>Tipo de crédito</td>
                  <td><?php echo $credit_card['credit_type']; ?></td>
                </tr>
                <tr>
                  <td>Fecha de apertura</td>
                  <td><?php echo $credit_card['opening_date']; ?></td>
                </tr>
                <tr>
                  <td>Estado</td>
                  <td>Activa</td>
                </tr>
                <tr>
                  <td>Límite de crédito</td>
                  <td><?php echo formatCurrencyFromCountry($credit_card['credit_limit'], $credit_card['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>Saldo actual</td>
                  <td><?php echo formatCurrencyFromCountry($credit_card['current_balance'], $credit_card['currency_code']); ?></td>
                </tr>
                <tr>
                  <td>% Pagos a tiempo</td>
                  <td><?php echo $credit_card['on_time_payments']; ?></td>
                </tr>
                <tr>
                  <td>Calendario de pagos</td>
                  <td>
                    <div class="payment-number-box" style="text-align: center;">
                      <?php
                      $counter = 0;
                      foreach ($credit_card['payment_calander'] as $payment_month => $payment_calander) {
                        $counter++;
                        $payment_type = '';
                        if ($payment_calander == 'on_time') {
                          $payment_type = 'good';
                        } elseif ($payment_calander == 'late') {
                          $payment_type = 'bad';
                        }
                      ?>
                        <div style="text-align: center; float: left; padding: 0 5px 5px;">
                          <div>
                            <span class="badge <?php echo $payment_type; ?>"></span>
                          </div>
                          <div class="pay-month">
                            <?php echo $payment_month; ?>
                          </div>
                        </div>

                        <?php
                        // Add a clear:both after every 5th item
                        if ($counter % 5 == 0) {
                          echo '<div style="clear: both;"></div>';
                        }
                        ?>
                      <?php } ?>
                      <div style="clear: both;"></div>
                    </div>
                  </td>
                </tr>
              </table>
            </div>
          <?php } ?>
        </div>
        <!-- </div> -->
      </div>
      <!-- Credit Age Experience -->
      <div class="main-section">

        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Años de experiencia
          </div>
          <div class="puntual-number" <?php if ($array_json_data['card_age_experience'] >= 0 && $array_json_data['card_age_experience'] <= 2) { echo 'style = "color:red;"'; } elseif ($array_json_data['card_age_experience'] >= 3 && $array_json_data['card_age_experience'] <= 6) { echo 'style = "color:orange;"'; } elseif ($array_json_data['card_age_experience'] >= 7) { echo 'style = "color:green;"'; } ?>>
            <?php echo $array_json_data['card_age_experience']; ?>
          </div>
        </div>
        <table class="table punct-border">
          <tr>
            <?php if ($array_json_data['card_age_experience'] >= 0 && $array_json_data['card_age_experience'] <= 2) { ?>
              <td class="center"><span class="badge-bad">Deficiente</span></td>
            <?php } else { ?>
              <td>Deficiente</td>
            <?php } ?>

            <?php if ($array_json_data['card_age_experience'] >= 3 && $array_json_data['card_age_experience'] <= 6) { ?>
              <td class="center"><span class="badge-regular">Regular</span></td>
            <?php } else { ?>
              <td>Regular</td>
            <?php } ?>
            <?php if ($array_json_data['card_age_experience'] >= 7) { ?>
              <td class="center"><span class="badge-good">Muy Bueno</span></td>
            <?php } else { ?>
              <td>Muy Bueno</td>
            <?php } ?>
          </tr>
          <tr>
            <?php if ($array_json_data['card_age_experience'] >= 0 && $array_json_data['card_age_experience'] <= 2) { ?>
              <td class="center">0-2</td>
            <?php } else { ?>
              <td>0-2</td>
            <?php } ?>
            <?php if ($array_json_data['card_age_experience'] >= 3 && $array_json_data['card_age_experience'] <= 6) { ?>
              <td class="center">3-6</td>
            <?php } else { ?>
              <td>3-6</td>
            <?php } ?>
            <?php if ($array_json_data['card_age_experience'] >= 7) { ?>
              <td class="center">7 o más</td>
            <?php } else { ?>
              <td>7 o más</td>
            <?php } ?>
          </tr>
        </table>
        <!-- </div> -->
      </div>
      <!-- Recent Enquires Section -->
      <div class="main-section">

        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Consultas recientes
          </div>
          <div class="puntual-number" <?php if ($array_json_data['total_consultants'] >= 19) { echo 'style = "color:red;"'; } elseif ($array_json_data['total_consultants'] >= 13 && $array_json_data['total_consultants'] <= 18) { echo 'style = "color:orange;"'; } elseif ($array_json_data['total_consultants'] >= 0 && $array_json_data['total_consultants'] <= 12) { echo 'style = "color:green;"'; } ?>>
            <?php echo $array_json_data['total_consultants']; ?>
          </div>
        </div>
        <table class="table punct-border">
          <tr>
            <?php if ($array_json_data['total_consultants'] >= 19) { ?>
              <td class="center"><span class="badge-bad">Deficiente</span></td>
            <?php } else { ?>
              <td>Deficiente</td>
            <?php } ?>
            <?php if ($array_json_data['total_consultants'] >= 13 && $array_json_data['total_consultants'] <= 18) { ?>
              <td class="center"><span class="badge-regular">Regular</span></td>
            <?php } else { ?>
              <td>Regular</td>
            <?php } ?>
            <?php if ($array_json_data['total_consultants'] >= 0 && $array_json_data['total_consultants'] <= 12) { ?>
              <td class="center"><span class="badge-good">Muy Bueno</span></td>
            <?php } else { ?>
              <td>Muy Bueno</td>
            <?php } ?>
          </tr>
          <tr>
            <?php if ($array_json_data['total_consultants'] >= 19) { ?>
              <td class="center">19 or more</td>
            <?php } else { ?>
              <td>19 o más</td>
            <?php } ?>
            <?php if ($array_json_data['total_consultants'] >= 13 && $array_json_data['total_consultants'] <= 18) { ?>
              <td class="center">13-18</td>
            <?php } else { ?>
              <td>13-18</td>
            <?php } ?>
            <?php if ($array_json_data['total_consultants'] >= 0 && $array_json_data['total_consultants'] <= 12) { ?>
              <td class="center">0-12</td>
            <?php } else { ?>
              <td>0-12</td>
            <?php } ?>
          </tr>
        </table>
        <?php if (!empty($array_json_data['enquiries'])) { ?>
          <div class="subsection-title">
            <table class="table social-popular-below-box">
              <?php foreach ($array_json_data['enquiries'] as $key => $enquiry) { ?>
                <tr>
                  <td><?php echo $enquiry['company_name']; ?></td>
                  <td><?php echo $enquiry['enquiry_date']; ?></td>
                </tr>
              <?php } ?>
            </table>
          </div>
        <?php } ?>
        <!-- </div> -->
      </div>
      <!-- Alerts Section -->
      <div class="main-section">

        <div class="section-title-puntualidad">
          <div class="puntualidad">
            Alertas
          </div>
          <div class="puntual-number" <?php if ($array_json_data['alerts'] > 19) { echo 'style = "color:red;"'; } ?>>
            <?php echo count($array_json_data['alerts']); ?>
          </div>
        </div>
        <?php if (!empty($array_json_data['alerts'])) { ?>
          <table class="table punct-border">
            <?php foreach ($array_json_data['alerts'] as $code => $message) { ?>
              <tr>
                <td>
                  <div class="row text-center inside-acc">
                      <div class="col">
                        <div class="alert alert-warning d-flex align-items-center justify-content-center mb-2">
                          <span role="img" aria-label="icon" style="margin-right: 10px;">
                            <img draggable="false" role="img" class="emoji" alt="⚠️" src="https://s.w.org/images/core/emoji/15.1.0/svg/26a0.svg">
                          </span>
                          <span><?php echo $message['uiMessage']; ?></span>
                        </div>
                      </div>
                    </div>
                  </td>
              </tr>
          <?php } ?>
          </table>
        <?php } ?>
        <!-- </div> -->
      </div>
    </div>
  </body>

  </html>

<?php
  $html = ob_get_clean();

  $dompdf->loadHtml($html, 'UTF-8');
  $dompdf->setPaper('A4', 'portrait');
  $dompdf->render();

  header('Content-Type: application/pdf');
  header('Content-Disposition: attachment; filename="credit_report.pdf"');
  echo $dompdf->output();
  exit;
}


function getLocaleForCountry($countryCode) {
    $map = [
        'US' => 'en_US',
        'MX' => 'es_MX',
        'IN' => 'en_IN',
        'JP' => 'ja_JP',
        'FR' => 'fr_FR',
        'DE' => 'de_DE',
    ];
    return $map[strtoupper($countryCode)] ?? 'en_US';
}

function getCurrencyCodeFromCountry($countryCode) {
    $map = [
        'US' => 'USD',
        'IN' => 'INR',
        'MX' => 'MXN',
        'GB' => 'GBP',
        'JP' => 'JPY',
        'DE' => 'EUR',
        'FR' => 'EUR',
        'IT' => 'EUR',
        'CA' => 'CAD',
        'AU' => 'AUD',
        // Add more as needed
    ];
    return $map[strtoupper($countryCode)] ?? 'USD';
}

function formatCurrencyFromCountry($amount, $countryCode, $locale = 'en_US') {
    $currencyCode = getCurrencyCodeFromCountry($countryCode);
    $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
    return $formatter->formatCurrency($amount, $currencyCode);
}

function filterCardsByDate($cards, $startDate = null, $endDate = null) {
    /*$start = $startDate ? strtotime($startDate) : null;
    $end = $endDate ? strtotime($endDate) : null;

    $filtered = array_filter($cards, function ($card) use ($start, $end) {
        $openingDate = isset($card['opening_date']) ? strtotime($card['opening_date']) : null;
        if (!$openingDate) return false;

        if ($start && $openingDate < $start) return false;
        if ($end && $openingDate > $end) return false;

        return true;
    });

    // Reindex the array to start from 0
    return array_values($filtered);*/

    $end = $endDate ? strtotime($endDate) : time(); // default to now if not provided

    $filtered = array_filter($cards, function ($card) use ($end) {
        $openingDate = isset($card['opening_date']) ? strtotime($card['opening_date']) : null;
        if (!$openingDate) return false;

        // Only include cards from the past until the endDate
        return $openingDate <= $end;
    });

    return array_values($filtered); // Reindex array
}

function filterEnquiriesByDate(array $enquiries, $startDate = null, $endDate = null): array {
    /*$start = $startDate ? strtotime($startDate) : null;
    $end = $endDate ? strtotime($endDate) : null;

    $filtered = array_filter($enquiries, function ($enquiry) use ($start, $end) {
        if (empty($enquiry['enquiry_date'])) return false;

        $enquiryTime = strtotime($enquiry['enquiry_date']);
        if ($start && $enquiryTime < $start) return false;
        if ($end && $enquiryTime > $end) return false;

        return true;
    });

    return array_values($filtered); // Reindex the array*/

    $end = $endDate ? strtotime(date('Y-m-t 23:59:59', strtotime($endDate))) : null; // End of selected month

    $filtered = array_filter($enquiries, function ($enquiry) use ($end) {
        if (empty($enquiry['enquiry_date'])) return false;

        $enquiryTime = strtotime($enquiry['enquiry_date']);

        // Include only if enquiry date is <= end of selected month
        if ($end && $enquiryTime > $end) return false;

        return true;
    });

    return array_values($filtered); // Reindex
}

function calculateCreditAgeExperience($cards, $startDate = null, $endDate = null) {
  $filtered_cards = filterCardsByDate($cards, $startDate, $endDate);
  $earliestDate = null;

    foreach ($filtered_cards as $card) {
        if (!empty($card['opening_date'])) {
            $date = DateTime::createFromFormat('Y-m-d', $card['opening_date']);
            if ($date && (!$earliestDate || $date < $earliestDate)) {
                $earliestDate = $date;
            }
        }
    }

    if (!$earliestDate) {
        return 0;
    }

    $now = new DateTime();
    $interval = $earliestDate->diff($now);

    return (int)$interval->y; // Return only full years
}

function formatDateSpanish($dateStr) {
    $date = DateTime::createFromFormat('Y-m-d', $dateStr);
    if (!$date) return '';

    // Spanish month names
    $months = [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre'
    ];

    $day = $date->format('d');
    $month = $months[(int)$date->format('m')];
    $year = $date->format('Y');

    return "{$day} | {$month} | {$year}";
}