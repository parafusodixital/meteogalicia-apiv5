<?php
namespace Parafusodixital\MeteogaliciaApiv5;

class MeteogalRainObservationRequest
{
	const BASE_URL =
		"https://servizos.meteogalicia.gal/mgrss/observacion/ultimosHorariosEstacions.action";

	function getPrecipitationFromStation($idStation)
	{
		$params = [
			"idEst" => $idStation,
			"idParam" => "PP_SUM_1.5m",
			"numHoras" => 24
		];
		$url = self::BASE_URL . "?" . http_build_query($params);
		echo $url . "\n";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, 0);

		$result = curl_exec($ch);
		$total = $this->getValue($result);
		return new MeteogalRainData($total);
	}

	private function getValue($response)
	{
		$result = 0;
		$json = json_decode($response, TRUE);
		$values = $json["listHorarios"][0]["listaInstantes"];
		foreach($values as $key=>$value)
		{
			$aux = $value["listaMedidas"][0];
			if(1 == $aux["lnCodigoValidacion"])
			{
				$result += $aux["valor"];
			}
		}
		return $result;
	}

}
