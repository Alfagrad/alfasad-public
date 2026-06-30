<div x-data="{ show: @entangle('show') }" x-show="show" x-cloak>


    <div class="fixed left-0 top-0 w-full h-screen z-50 bg-black bg-opacity-70 center">

        <div x-show="show" x-transition @click.outside="show=false"
            class="w-11/12 max-w-[500px] h-auto max-h-[95vh] bg-white relative">

            <div @click="show=false"
                class="absolute -top-4 -right-10 text-white hover:text-main font-bold text-4xl cursor-pointer transition-all">
                ×</div>

            <div class="center">
                <img src="{{ asset('assets/img/logo.jpg') }}" alt="Alfastok logo" class="w-52 py-4">
            </div>

            <div class="text-2xl font-bold text-center py-4 -mx-1 color-main rounded">
                {{ $feedback->title() }}
                <div class="text-sm">{{ $subtitle }}</div>
            </div>

            <div class="p-5 overflow-y-auto max-h-[calc(90vh - 160px)] box-border">

                <form class="space-y-6" wire:submit.prevent="store" enctype="multipart/form-data">

                    {{ csrf_field() }}

                    <div class="space-y-1">
                        <div class="popup_field-title">Комментарий <span>*</span></div>
                        <textarea class="p-sm-square" placeholder="Ваше сообщение, ссылка..." wire:model="form.comment" required></textarea>
                        <div class="msg-error">
                            @error('form.comment')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div>Прикрепить файл</div>
                        <label class="flex-x-2 ic">
                            <img src="{{ asset('assets/img/clip.png') }}" alt="clip">
                            <input type="file" wire:model="form.attach">
                        </label>
                        <div class="msg-error">
                            @error('form.attach')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="">
                        <label class="popup_checkbox">
                            <input type="checkbox" wire:model="form.is_confidential" value="1" />
                            Я настаиваю на конфиденциальности
                        </label>
                        <div class="msg-error">
                            @error('form.is_confidential')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="_popup_button text-center">
                        <button class="color-main hoverable p-lg" type="submit">Отправить</button>
                        <div class="msg-error">
                            @error('form.type')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="msg-error">
                            @error('form.item_uuid')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>
</div>
