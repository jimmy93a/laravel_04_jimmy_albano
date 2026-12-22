<x-layout>

<div class="container-fluid min-vh-100 bgimage">
    <div class="row justify-content-center align-items-center h-100">
        <div class="col-12">
            <h1 class="text-center display-1 m-5 fw-bold">Chi sono</h1>
        </div>
        <div class="col-12 col-md-6 mb-5 px-5">
            <p class="mb-2">Ho 33 anni e negli ultimi 5 ho passato tantissimo tempo a formarmi e a seguire corsi su tutto ciò che mi appassiona: tecnologia, computer, modellazione 3D, stampa 3D (un amore infinito!), programmazione e tanto altro.</p>
        
            <p class="mb-2">Ho sempre avuto una gran voglia di imparare, ma spesso mi sono fermato ai corsi, senza riuscire a mettere davvero in pratica quello che avevo imparato.</p>

            <p class="mb-2">Adesso, però, è arrivato il momento di cambiare! Con questo blog voglio mettermi alla prova, realizzare progetti, condividere le mie esperienze e raccontare il mio percorso.</p>

            <p class="mb-2">Ma vorrei anche essere d'aiuto a chi, come me, non ha ancora trovato la propria strada e cerca di capire quale percorso intraprendere, evitando corsi inutili, truffe e sprechi di tempo e denaro.</p>

            <p class="mb-2">Perché imparare è bellissimo, ma adesso è arrivato il momento di passare all'azione!</p>
        </div>
        <div class="col-12 col-md-6">
            <img src="/img/foto_uff.webp" alt="Immagine profilo di Jimmy Albano" class="img-fluid imgProfilo">
        </div>
    </div>
</div>

<section>
    <div class="container userHeight">
        <div class="row h-100 justify-content-around align-items-center">
            <div class="col-12">
                <h2 class="text-center display-3 m-5 fw-bold white-text" >I professori che mi hanno formato</h2>
            </div>
            @foreach ($teachers as $teacher)
                <div class="col-12 col-md-4 mb-3">
                    <x-card-teacher

                    teacherId="{{$teacher['id']}}"
                    teacherName="{{$teacher['name']}}"
                    teacherSurname="{{$teacher['surname']}}"
                    teacherRole="{{$teacher['role']}}"
                    teacherImg="{{$teacher['img']}}"

                    >

                    </x-card-teacher>
                </div>
            @endforeach
        </div>
    </div>
</section>

</x-layout>