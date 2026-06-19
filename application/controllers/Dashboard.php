<?php defined('BASEPATH') or exit('No direct script access allowed');



class Dashboard extends My_Controller
{
	public function __construct()
	{
		parent::__construct();
		auth_check(); // check login auth
		$this->load->model('dashboard_model', 'dashboard_model');
	}

	//--------------------------------------------------------------------------

	public function index()
	{

		$data['title'] = 'Dashboard';

		$data['graphData'] = array();

		// Get data from the model
		$graphData = $this->dashboard_model->getMonthlyCounts();
		$daysGraphData = $this->dashboard_model->getLast10DaysData();

		// Process monthly graph data
		$months = array_column($graphData, 'month_name');
		$quotedMonths = array_map(function ($month) {
			return "'" . $month . "'";
		}, $months);
		$monthString = implode(',', $quotedMonths);

		$impressions = array_column($graphData, 'impressions');
		$impressionsString = implode(',', $impressions);

		$clicks = array_column($graphData, 'clicks');
		$clicksString = implode(',', $clicks);

		$data['graphData']['month_name'] = $monthString;
		$data['graphData']['impressions'] = $impressionsString;
		$data['graphData']['clicks'] = $clicksString;

		// Process 10-days graph data
		$dates = array_column($daysGraphData, 'date');
		$quotedDates = array_map(function ($date) {
			return "'" . $date . "'";
		}, $dates);
		$dateString = implode(',', $quotedDates);

		$dayImpressions = array_column($daysGraphData, 'impressions');
		$dayImpressionsString = implode(',', $dayImpressions);

		$revenues = array_column($daysGraphData, 'revenue');
		$revenuesString = implode(',', $revenues);

		$data['graphData']['date'] = $dateString;
		$data['graphData']['day_impressions'] = $dayImpressionsString;
		$data['graphData']['revenue'] = $revenuesString;


		$this->load->view('includes/_header', $data);

		$this->load->view('dashboard/general');

		$this->load->view('includes/_footer');

	}

}
?>