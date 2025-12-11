<!-- <div class="center"> -->
<section class="container organizer__new-tour" xmlns="http://www.w3.org/1999/html">

    <div class="back-n-wrap" data-page="tours">
        <a href="/tours"><span>назад в Туры</span></a>
    </div>

    <div class="new-tour__heading">
        <div>Опубликовать тур по программе</div>
        <div class="heading__program-name">АФРИКА XL. ОТ ПУСТЫНИ НАМИБ ДО ВОДОПАДА ВИКТОРИЯ</div>
    </div>

    <div id="tour-info">

        <div id="tour-about" class="new-tour__form-block">

            <h2 class="block-title">О ТУРЕ</h2>

            <div class="form-block__field">
                <label for="start-date">Дата начала<span class="required"></span></label>
                <input id="start-date" name="#" type="date" data-placeholder="дд.мм.гггг" required>
            </div>

            <div class="form-block__field">
                <label for="status">Статус тура<span class="required"></span></label>

                <div class="select-cover">
                    <select id="status" name="" required>
                        <option selected disabled value="">из списка</option>
                        <option value="1">гарантирован</option>
                        <option value="2">идет набор</option>
                    </select>
                </div>
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Blanditiis labore minima obcae</p>
                    </div>
                </div>
            </div>


            <div class="form-block__field">
                <label for="season">Тип сезона<span class="required"></span></label>
                <div class="select-cover">
                    <select id="season" name="" required>
                        <option selected disabled value="">из списка</option>
                        <option value="1">высокий</option>
                        <option value="2">низкий</option>
                        <option value="3">межсезонье</option>
                        <option value="4">нет сезоности</option>
                    </select>
                </div>
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Blanditiis labore minima obcae</p>
                    </div>
                </div>
            </div>

            <div class="form-block__field">
                <label for="t-min">Погода</label>
                <span class="text">от</span><input id='t-min' type="text" placeholder="t">
                <span class="text">до</span><input id='t-max' type="text" placeholder="t">
                <span class="text">C&deg;</span>
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Blanditiis labore minima obcae</p>
                    </div>
                </div>
            </div>

        </div>

        <div id="tour-price" class="new-tour__form-block">

            <h2 class="block-title">Стоиомсть</h2>


            <div class="form-block__field">
                <label for="price">Цена<span class="required"></span></label>
                <input id="price" name="#" type="number" min="1" placeholder="за 1 место" required>
                <div class="select-cover currency">
                    <select id="" name="" required>
                        <option selected disabled value="">валюта</option>
                        <option value="1">₽</option>
                        <option value="2">$</option>
                        <option value="3">€</option>
                    </select>
                </div>
            </div>


            <div class="form-block__field">
                <label for="available">Свободных мест<span class="required"></span></label>
                <input id="available" type="number" min="1" max="50" required>
            </div>

            <div class="form-block__field">
                <label for="discount">Скидка</label>
                <input id="discount" type="number" min="1" max="100">
                <span class="text">%</span>
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Blanditiis labore minima obcae</p>
                    </div>
                </div>
            </div>

            <div class="form-block__field">
                <input id="kids-price" type="checkbox">
                <label for="kids-price"><span class="text">есть скидки на участие детей</span></label>
            </div>

        </div>

        <div id="booking-details" class="new-tour__form-block">

            <h2 class="block-title">бронирование</h2>

            <div class="form-block__field">
                <label for="prepayment">Предоплата</label>
                <input id="prepayment" type="number" min="0" max="100">
                <span class="text">%</span>
            </div>

            <div class="form-block__field">
                <label for="pay-until">100% оплата за</label>
                <input id="pay-until" type="number" min="0">
                <span class="text">дней до начала</span>
            </div>

            <div class="form-block__field top-space">
                <span class="text">Условия бронирования и оплаты</span>
                <textarea id="payment-extra" rows="1"></textarea>
            </div>

            <div class="form-block__field">
                <span class="text">Условия отмены и возврата<span>
                <textarea id="refund" rows="1"></textarea>
            </div>

        </div>

    </div>


    <div id="extra-costs">
        <h2>В ЦЕНУ ТУРА НЕ ВКЛЮЧЕНО</h2>

        <div>
            <div class="extra-costs__title">Обязательные расходы
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Отметьте расходы по программе не включеные в цену тура, но требующие <span class="blue bold">обязательной</span> оплаты для участия.</p>
                        <p>Все не отмеченные в данном блоке расходы по программе считаются включенными в цену тура.</p>
                    </div>
                </div>
            </div>

            <div class="extra-costs__field">
                <input id="transfer" type="checkbox">
                <label for="transfer"><span>трансфер до места сбора группы</span></label>

                <div class="extra-costs__block hide-element">
<!--                    <div class="text">Как добраться из Москвы</div>-->
                    <textarea id="transfer-comment" rows="2" placeholder="как добраться до места из Москвы"></textarea>
                    <div class="group">
                        <label for="transfer-costs">Расходы</label>
                        <input id="transfer-costs" name="#" type="number" min="0" placeholder="сумма затрат">
                        <div class="select-cover currency">
                            <select id="" name="" required>
                                <option selected disabled value="">валюта</option>
                                <option value="1">₽</option>
                                <option value="2">$</option>
                                <option value="3">€</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="extra-costs__field">
                <input id="accommodation" type="checkbox">
                <label for="accommodation"><span>проживание</span></label>
                <div class="extra-costs__block hide-element">
<!--                    <div class="text">Какие дни не включены</div>-->
                    <textarea id="" rows="2" placeholder="в какие дни проживание не включено"></textarea>
                    <div class="group">
                        <label for="">Расходы</label>
                        <input id="" name="#" type="number" min="0" placeholder="сумма затрат">
                        <div class="select-cover currency">
                            <select id="" name="" required>
                                <option selected disabled value="">валюта</option>
                                <option value="1">₽</option>
                                <option value="2">$</option>
                                <option value="3">€</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="extra-costs__field">
                <input id="meal" type="checkbox">
                <label for="meal"><span>питание</span></label>
                <div class="extra-costs__block hide-element">
<!--                    <div class="text">Что не включено</div>-->
                    <textarea id="" rows="2" placeholder="в какие дни питание не включено"></textarea>
                    <div class="group">
                        <label for="">Расходы</label>
                        <input id="" name="#" type="number" min="0" placeholder="сумма затрат">
                        <div class="select-cover currency">
                            <select id="" name="" required>
                                <option selected disabled value="">валюта</option>
                                <option value="1">₽</option>
                                <option value="2">$</option>
                                <option value="3">€</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="extra-costs__field">
                <input id="visa" type="checkbox">
                <label for="visa"><span>виза для граждан РФ</span></label>
                <div class="extra-costs__block hide-element">
<!--                    <div class="text">Информация о визе</div>-->
                    <textarea id="" rows="2" placeholder="информация о визе"></textarea>
                    <div class="group">
                        <label for="">Расходы</label>
                        <input id="" name="#" type="number" min="0" placeholder="сумма затрат">
                        <div class="select-cover currency">
                            <select id="" name="" required>
                                <option selected disabled value="">валюта</option>
                                <option value="1">₽</option>
                                <option value="2">$</option>
                                <option value="3">€</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="extra-costs__field">
                <input id="insurance" type="checkbox">
                <label for="insurance"><span>страховка</span></label>
                <div class="extra-costs__block hide-element">
<!--                    <div class="text">Информация о страховке</div>-->
                    <textarea id="" rows="2" placeholder="вид страхования"></textarea>
                    <div class="group">
                        <label for="">Расходы</label>
                        <input id="" name="#" type="number" min="0" placeholder="сумма затрат">
                        <div class="select-cover currency">
                            <select id="" name="" required>
                                <option selected disabled value="">валюта</option>
                                <option value="1">₽</option>
                                <option value="2">$</option>
                                <option value="3">€</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="add-elem">добавить</div>
        </div>

        <div>
            <div class="extra-costs__title">Дополнительные расходы
                <div class="help hover">
                    <div class="help-pop-up top fade hide-element">
                        <span class="close-pop-up"></span>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Blanditiis labore minima obcae</p>
                    </div>
                </div>
            </div>
            <div class="add-elem">добавить</div>
        </div>
    </div>

    <div class="new-tour__bottom">
        <div class="btn-orange">
            <span>ОПУБЛИКОВАТЬ</span>
        </div>
    </div>

</section>

<div id="template" class="extra-costs__field hide-element">
    <div class="delete-elem">удалить</div>
    <div class="extra-costs__block">
        <textarea id="" rows="2" placeholder="комментарий"></textarea>
        <div class="group">
            <label for=""></label>
            <input id="" name="#" type="number" min="0" placeholder="сумма затрат">
            <div class="select-cover currency">
                <select id="" name="" required>
                    <option selected disabled value="">валюта</option>
                    <option value="1">₽</option>
                    <option value="2">$</option>
                    <option value="3">€</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- закрывающий тег к <div class="center"> (начало в nav.php) -->
<!--</div>-->
