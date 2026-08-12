<?php
    class BrapiService{
        private string $token = "oANWucbFT69KSqrsrRLHN3";
        private string $baseUrl = "https://brapi.dev/api";

        public function buscarCotacao(string $tickers): array {
            $url = "{$this->baseUrl}/quote/{$tickers}?token={$this->token}";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $resposta = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if($httpCode !== 200 || !$resposta){
                return ['erro' => 'Não foi possível buscar cotações na Brapi..'];
            }

            return json_decode($resposta, true);
        }
    }
?>