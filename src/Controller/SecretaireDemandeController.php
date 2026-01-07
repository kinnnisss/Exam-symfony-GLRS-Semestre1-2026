<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Form\ValidationDemandeType;
use App\Service\DemandeServiceInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


class SecretaireDemandeController extends AbstractController
{
    public function __construct(private readonly DemandeServiceInterface $demandeService) {}


#[Route('/secretaire/demandes/{id}', name: 'secretaire_demandes_show', requirements: ['id' => '\d+'])]
public function show(?Demande $demande, Request $request): Response
{
    if (!$demande) {
        throw $this->createNotFoundException("Demande introuvable.");
    }

    $form = $this->createForm(ValidationDemandeType::class, $demande);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $data = $request->request->all();
        $formName = $form->getName();

        if (isset($data[$formName]['valider'])) {
            $this->demandeService->validerDemande($demande);
            $this->addFlash('success', 'Demande validée.');
            return $this->redirectToRoute('secretaire_demandes_show', ['id' => $demande->getId()]);
        }

        if (isset($data[$formName]['refuser'])) {
            $this->demandeService->refuserDemande($demande);
            $this->addFlash('warning', 'Demande refusée.');
            return $this->redirectToRoute('secretaire_demandes_show', ['id' => $demande->getId()]);
        }

        $this->addFlash('danger', 'Action inconnue. Veuillez réessayer.');
        return $this->redirectToRoute('secretaire_demandes_show', ['id' => $demande->getId()]);
    }

    return $this->render('secretaire/demande_validation.html.twig', [
        'demande' => $demande,
        'form' => $form->createView(),
    ]);
}

}
