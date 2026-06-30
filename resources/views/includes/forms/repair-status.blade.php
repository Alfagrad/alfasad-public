<div class="open_service-repare-status">

    <div class="container">

        <div class="open_service-repare-status-wrapper">
            <div class="open_service-repare-status_form-block">
                <h2>Проверить статус ремонта</h2>
                <div class="page-title">
                    Введите номер квитанции или серийный номер, нажмите Проверить:
                </div>

                <div class="open_service-repare-status_form-line">
                    <div class="title">
                        Квитанция:
                    </div>
    
                    <div class="input">
                        <input type="text"
                               name="receipt_number">
                    </div>
    
                    <div class="button js-get-receipt">
                        Проверить
                    </div>
                </div>
    
                <div class="open_service-repare-status_form-line">
                    <div class="title">
                        Серийный номер:
                    </div>
    
                    <div class="input">
                        <input type="text"
                               name="serial_number">
                    </div>
    
                    <div class="button js-get-serial">
                        Проверить
                    </div>
                </div>
                <p class="mb-4">При вводе серийгого номера, используйте только цифровые символы (0-9). Например:</p>
                <p class="mb-4">Для серийного номера "0060811PSG0000004" нужно вводить только "00608110000004"</p>
            </div>

            <div class="open_service-repare-status-qr">
                <span class="page-title">Сервисный чат-бот: подскажет и поможет 24/7</span>
                <a href="https://t.me/Alefservise_bot"
                    target="_blank"
                    title="lefservice-bot"
                    class="center flex w-fit mb-2 my-0 mx-auto">
                        <img 
                            class="mt-2" 
                            style="width: 150px" 
                            src="{{ asset('/storage/marketing/qr-code-sm-alefservice-bot.jpg') }}" 
                            alt="alefservice-bot">
                </a>
                <span style="text-align: center; color: #251c86;"><b>@Alefservise_bot</b></span>
            </div>
        </div>

        <div class="open_service-repare-status_info-block js-repair-info"></div>

    </div>

</div>
