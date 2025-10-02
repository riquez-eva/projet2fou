<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VinylController extends AbstractController
{
    #[Route('/vinyl')]
    public function index()
    {
       return new Response('coucou');
    }

    #[Route('/browse/{truc}')]
    public function browse(string $truc = null):Response
    {
        if($truc){
            $title = 'Genre: '. ucwords(str_replace('-', ' ', $truc));
        } else {
            $title = 'All Genres';
        }


        return new Response($title);
    }
}
