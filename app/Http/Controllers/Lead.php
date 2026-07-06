<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\RefreshModel;
use GuzzleHttp\Client;

class Lead extends Controller
{
	private $response;
	public function cURL($id)
	{
		$accessToken = RefreshModel::first();
		$accessToken = $accessToken->access_token;
		$client = new Client();
		$response = $client->request('GET', 'https://www.zohoapis.com/crm/v6/Leads?fields='.$id, [
			'headers' => [
				'Authorization' => "Bearer {$accessToken}",
			],
		]);
		$body = $response->getBody();
		$this->response = $body->getContents();   
	}
	public function LeadView()
	{
		$this->cURL('Country');
		return view('components.pages.page-lead',['data'=>(json_decode($this->response, true))['data']]);
	}
	public function LeadLanguage(){
		$this->cURL('Language');
		return view('components.pages.page-language',['data'=>(json_decode($this->response, true))['data']]);
	}
	public function LeadMobile()
	{
		$this->cURL('Mobile');
		return view('components.pages.page-mobile',['data'=>(json_decode($this->response, true))['data']]);
	}
	public function LeadSource()
	{
		$this->cURL('Lead_Source');
		return view('components.pages.page-leadSource',['data'=>(json_decode($this->response, true))['data']]);
	}
	public function LeadInterest()
	{
		$this->cURL('Treatments');
		// dd((json_decode($this->response, true))['data']);
		return view('components.pages.page-interest',['data'=>(json_decode($this->response, true))['data']]);
	}
	public function ProgrammaticEventTriggers()
	{
		$rate = array();
		$company = array();
		$tmpCompany = null;
		$counter = 0;
		$this->cURL('Treatments');
		foreach((json_decode($this->response, true))['data'] as $item)
		{
			if($tmpCompany==null){
				$tmpCompany = ($item["Treatments"])[0];
			}else{
				if($tmpCompany!==($item["Treatments"])[0]){
					array_push($company,($item["Treatments"])[0]);
					$tmpCompany = ($item["Treatments"])[0];
				}
			}

		}
		$company = array_unique($company);
		foreach($company as $item){
			foreach((json_decode($this->response, true))['data'] as $subItem){
				if($item == ($subItem["Treatments"])[0]){
					$counter+=1;
				}
			}
			array_push($rate,$counter);
		}
		return response()->json([
			'names'=>array_values($company),
			'counts'=>$rate,
		]);
	}

}
