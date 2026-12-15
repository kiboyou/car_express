<div class="section6 bg-gray-800 text-white py-10 mt-38">
    <footer class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-4 justify-items-center">
        <div class="contacts flex flex-col items-center md:items-start">
            <p class="text-lg font-bold mb-2 text-gray-400">Contacts</p>
            <a href="tel:+21658486482" class="mb-1"><i class="fa-solid fa-phone"></i> +216 58486482</a>
            <a href="mailto:services@carexpress.ci"><i class="fa-solid fa-envelope"></i>
                services@carexpress.ci</a>
        </div>
        <div class="partenaire flex flex-col items-center md:items-start">
            <p class="text-lg font-bold mb-2 text-gray-400">Partenaire(s)</p>
            <img src="<?php echo e(asset('source/images/logo/logoB.png')); ?>" alt="logo-partenaires"
                class="w-24 filter grayscale hover:filter-none" />
        </div>
        <div class="newsletters flex flex-col items-center md:items-start">
            <p class="text-lg font-bold mb-2 text-gray-400">Newsletters</p>
            <form action="#" class="space-y-4">
                <input placeholder="E-mail" type="email" name="#"
                    class="w-full px-4 py-2 rounded-md text-gray-800 outline-none" />
                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md">Souscrire</button>
                <!-- <p class="text-sm mt-2">
                    Ne manquez plus jamais les dernières nouveautés et offres exclusives !
                    Abonnez-vous dès maintenant pour bénéficier d'avantages spéciaux réservés à nos membres.
                </p> -->
            </form>
        </div>
    </footer>
</div>
<?php /**PATH /var/www/html/resources/views/includes/footerclient.blade.php ENDPATH**/ ?>