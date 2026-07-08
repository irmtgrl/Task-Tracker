<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use App\Entity\Task;
use App\Form\TaskType;

final class FormController extends AbstractController
{
    #[Route('/form', name: 'app_form')]
    public function index(): Response
    {
        $task = new Task();
        $task->setTaskName("Write a blog post");
        $task->setDueDate(new \DateTime("today"));

        $form = $this->createForm(TaskType::class, $task);

        return $this->render('form/index.html.twig', [
            "form" => $form
        ]);
    }
}
