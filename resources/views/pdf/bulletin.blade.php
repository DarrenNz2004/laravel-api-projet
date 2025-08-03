<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin de {{ $eleve->user->prenom }} {{ $eleve->user->nom }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 30px 40px;
        }

        header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        header h1 {
            font-size: 24px;
            text-transform: uppercase;
            margin: 0;
            color: #1a1a1a;
        }

        header h2 {
            font-size: 16px;
            margin-top: 4px;
            font-weight: normal;
        }

        .info {
            margin-bottom: 25px;
        }

        .info p {
            margin: 4px 0;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th {
            background-color: #e0e0e0;
            text-transform: uppercase;
            font-size: 12px;
        }

        td, th {
            border: 1px solid #888;
            padding: 8px 6px;
            text-align: center;
        }

        td.left, th.left {
            text-align: left;
        }

        tr.note-excellent {
            background-color: #d9f7e4;
        }

        tr.note-faible {
            background-color: #fbe4e6;
        }

        .footer-summary {
            font-size: 13px;
            margin-top: 10px;
            line-height: 1.5;
        }

        .footer-summary strong {
            display: inline-block;
            width: 150px;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
            font-size: 13px;
        }

        .signature .date {
            margin-bottom: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>Bulletin Scolaire</h1>
    <h2>Période : {{ $periode }}</h2>
</header>

<section class="info">
    <p><strong>Élève :</strong> {{ $eleve->user->prenom }} {{ strtoupper($eleve->user->nom) }}</p>
    <p><strong>Classe :</strong> {{ $eleve->classe->nom ?? '-' }}</p>
</section>

<table>
    <thead>
        <tr>
            <th class="left">Matière</th>
            <th>Note</th>
            <th>Coefficient</th>
            <th>Total</th>
            <th class="left">Enseignant</th>
        </tr>
    </thead>
    <tbody>
        @foreach($notes as $note)
            @php
                $isExcellent = $note->note >= 16;
                $isFaible = $note->note < 10;
                $noteClass = $isExcellent ? 'note-excellent' : ($isFaible ? 'note-faible' : '');
            @endphp
            <tr class="{{ $noteClass }}">
                <td class="left">{{ $note->matiere->nom }}</td>
                <td>{{ number_format($note->note, 2) }}</td>
                <td>{{ $note->matiere->coefficient }}</td>
                <td>{{ number_format($note->note * $note->matiere->coefficient, 2) }}</td>
                <td class="left">{{ $note->matiere->enseignant->user->prenom }} {{ $note->matiere->enseignant->user->nom }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<section class="footer-summary">
    <p><strong>Moyenne Générale :</strong> {{ number_format($moyenne, 2) }} / 20</p>
    <p><strong>Mention :</strong> {{ $mention }}</p>
    <p><strong>Rang :</strong> {{ $rang }}</p>
    <p><strong>Appréciation :</strong> {{ $appreciation }}</p>
</section>

<div class="signature">
    <p class="date">Fait à Dakar, le {{ now()->format('d/m/Y') }}</p>
    <p><strong>Le Chef d’établissement</strong></p>
</div>

</body>
</html>