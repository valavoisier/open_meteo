<?php

namespace App\Controller;

use App\Service\OpenMeteoService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    public function __construct( private readonly OpenMeteoService $openMeteo ) 
    {}

    #[Route('/', name: 'app_weather')]
    public function index(Request $request): Response
    {
        $city = $request->query->get('city');
        $meteo = null;
        $error = null;

        if ($city) {
            try {
                $meteo = $this->openMeteo->getMeteo($city);
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        return $this->render('weather/index.html.twig', [
            'city' => $city, 
            'meteo' => $meteo, 
            'error' => $error,
        ]);
    }
}
