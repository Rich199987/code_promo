<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PromoCode;
use App\Models\produits;
use App\Models\Carte;
use App\Models\partenaire;
use App\Models\Promotion;
use Barryvdh\DomPDF\Facade\Pdf;

class MainController extends Controller
{
    // Page d'accueil
    public function index()
    {
        return view('index');
    }

    public function actualite()
    {
        return view('actualites');
    }


    // Afficher le formulaire pour obtenir un code promo
    public function obtenirCodePromo()
    {
        $availablePromos = PromoCode::with('produit')->get();
        return view('formcode', compact('availablePromos'));
    }

    // Générer un code promo
    public function genererCodePromo(Request $request)
    {
        $request->validate([
            'profile' => 'required',
            'location' => 'required',
        ]);

        // Logique pour générer un code promo
        return redirect()->route('formcode')->with('success', 'Votre code promo a été généré avec succès.');
    }

    // Afficher les informations pour obtenir une carte de fidélité
    public function obtenirCarteFidelite()
    {
        return view('formcarte');
    }

    // Souscrire à une carte de fidélité
    public function souscrireCarteFidelite(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Logique pour souscrire à une carte de fidélité
        return redirect()->route('formcarte')->with('success', 'Vous avez souscrit à une carte de fidélité avec succès.');
    }

    // Afficher les produits des partenaires
    public function promotion()
    {
        $products = Promotion::with('partenaire')->get();
        return view('produits', compact('products'));
    }

    // Afficher les produits des partenaires
    public function partenaires()
    {
        $partenaire = Partenaire::with('partenaires')->get();
        return view('partenaires', compact('partenaire'));
    }

    public function showLoyaltyCard()
    {
        // Exemple : Récupérer la carte de fidélité de l'utilisateur
        $card = Carte::where('email', request()->input('email'))->first();

        // Générer dynamiquement les URLs
        $qr_code_url = $card ? asset('storage/qrcodes/' . $card->card_number . '.png') : null;
        $pdf_url = $card ? asset('storage/cartes/' . $card->card_number . '.pdf') : null;

        return view('carte', compact('card', 'qr_code_url', 'pdf_url'));
    }

    public function storeLoyaltyCard(Request $request)
    {
        // Validation des données
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:cartes,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'payment_option' => 'required|in:credit_card,mobile_money',
        ]);

        // Génération d'un numéro de carte unique
        $cardNumber = 'CARD-' . strtoupper(uniqid());

        // Enregistrement des données dans la base de données
        $carte = Carte::create([
            'card_number' => $cardNumber,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'is_active' => true,
            'expiry_date' => now()->addYear(),
        ]);

        // Génération du PDF
        $pdf = Pdf::loadView('pdf.carte', compact('carte'));
        $pdfPath = storage_path('app/public/cartes/' . $carte->card_number . '.pdf');
        $pdf->save($pdfPath);

        // Redirection avec un message de succès et le lien vers le PDF
        return redirect()->route('formcarte')->with([
            'success' => 'Votre carte de fidélité a été créée avec succès !',
            'pdf_url' => asset('storage/cartes/' . $carte->card_number . '.pdf'),
        ]);
    }
}
