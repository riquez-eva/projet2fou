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
            $tracks = [
                ['song' => 'Gangsta\'s Paradise', 'artist' => 'Coolio'],
                ['song' => 'Waterfalls', 'artist' => 'TLC'],
                ['song' => 'Creep', 'artist' => 'Radiohead'],
                ['song' => 'Kiss from a Rose', 'artist' => 'Seal'],
                ['song' => 'On Bended Knee', 'artist' => 'Boyz II Men'],
                ['song' => 'Fantasy', 'artist' => 'Mariah Carey'],
            ];
                //dump($tracks);
       return $this->render('vinyl/index.html.twig',
    [
        'controller_name' => 'La boss',
        'title' => 'PB & Jams',
        'tracks' => $tracks,
    ]);
    }

    #[Route('/browse/{truc}')]
    public function browse($truc=null):Response
    {
        if($truc){
            $title = 'Genre: '. ucwords(str_replace('-', ' ', $truc));
        } else {
            $title = 'All Genres';
        }


        return new Response($title);
    }
}
