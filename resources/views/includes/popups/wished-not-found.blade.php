<style>
    #phone:focus,#name:focus {
        box-shadow: 0 0 5px rgb(174 13 54 / var(--tw-bg-opacity)); /* Легкая тень */
    }

</style>

<form action="{{ route('wished-not-found-submit.submit') }}"
      class="bg-white h-auto fixed text-black border-l-8 w-[235px] lg:w-[350px] z-[1000] border-main shadow-xl p-4 bottom-[20px] right-[20px] opacity-0 translate-y-[20px]"
      method="post"
      id="wished-popup"
      style="display: none; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);">
    {{ csrf_field() }}
    <div id="close-popup" class="absolute top-[5px] right-[5px] bg-transparent border-none cursor-pointer text-main text-3xl">&times;</div>
    <h3 class="text-lg font-semibold" style="line-height: 1.2rem;">Не нашли то, что искали?</h3>
    <p class="mt-2">Оставьте ваш номер, или напишите нам в <a href="https://wa.me/375447784864" target="_blank" style="color: green;">WhatsApp</a></p>
    <div class="text-sm mt-2" id="popup-form" novalidate>
        <label for="name" class="block">Ваше имя:</label>
        <input type="text" id="name" name="name" class="border-2 border-solid text-base mt-[10x] mb-[10px] px-4 py-1 w-full focus:brightness-90 focus:outline-none" required style="transition: border-color 0.3s ease-in-out;">
        <label for="phone" class="block">Ваш номер:</label>
        <input type="text" id="phone" name="phone" class="border-2 border-solid text-base mt-[10x] mb-[10px] px-4 py-1 w-full focus:brightness-90 focus:outline-none" required style="transition: border-color 0.3s ease-in-out;">
        <div id="success-message" style="display: none; color: green; margin-top: 5px;margin-bottom: 5px;">
            Данные успешно отправлены!
        </div>
        <div id="error-message" style="display: none; color: red; margin-top: 10px;margin-bottom: 5px;">
            Произошла ошибка при отправке данных.
        </div>
        <button type="submit" class="bg-main text-white border-none cursor-pointer px-2 py-1.5 text-sm transition hover:opacity-90" onclick="ym(98204496,'reachGoal','zayavka_10s_na_saite')">Отправить</button>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/animejs@3.2.1/lib/anime.min.js"></script>
@vite('resources/js/wished_not_found.js')
