<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class DefaultController extends AbstractController
{
    /**
     * @Route("/app/", name="home", defaults={"reactRouting": null})
     */
    public function index()
    {
        return $this->render('default/index.html.twig');
    }

    /**
     * @Route("/test", name="test", defaults={"reactRouting": null})
     */
    public function fileAction(UserPasswordEncoderInterface $encoder, EntityManagerInterface $em)
    {
        $user = $em->getRepository(User::class)->find(1);
        $pass = $encoder->encodePassword($user, 'admin');
        var_dump($pass);
        
        return $this->render('default/index.html.twig');
    }
}
