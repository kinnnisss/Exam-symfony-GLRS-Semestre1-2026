<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Form\DemandeType;
use App\Service\DemandeServiceInterface;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PatientDemandeController extends AbstractController
{
    public function __construct(private readonly DemandeServiceInterface $demandeService) {}

    #[Route('/patient/demande', name: 'patient_demande_create')]
    public function create(Request $request): Response
    {
        $demande = new Demande();
        $form = $this->createForm(DemandeType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $telephone = (string) $form->get('telephone')->getData();

            try {
                $this->demandeService->createDemandeFromForm($demande, $telephone);
                $this->addFlash('success', 'Demande enregistrée avec succès.');
                return $this->redirectToRoute('patient_demande_create');
            } catch (RuntimeException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->render('patient/demande_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
