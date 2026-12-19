<div class="c-form js-cf7-input">
    <div class="c-form__item">
        <label>氏名<br>
            [text* your-name autocomplete:name]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>メールアドレス<br>
            [email* your-email autocomplete:email]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>URL<br>
            [url* url]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>電話番号<br>
            [tel* tel]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>数値<br>
            [number* number]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>日付<br>
            [date* date]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>テキストエリア<br>
            [textarea* your-message]
        </label>
    </div>
    <br><br>

    <div class="c-form__item">
        <label>ドロップダウンメニュー<br>
            [select* select "選択肢 1" "選択肢 2" "選択肢 3"]
        </label>
    </div>
    <br><br>

    <fieldset class="c-form__item">
        <legend>チェックボックス</legend>
        [checkbox checkbox use_label_element "選択肢 1" "選択肢 2" "選択肢 3"]
    </fieldset>
    <br><br>

    <fieldset class="c-form__item">
        <legend>ラジオボタン</legend>
        [radio radio use_label_element "選択肢 1" "選択肢 2" "選択肢 3"]
    </fieldset>
    <br><br>
    <button type="button" class="c-form-confirm_button js-cf7-confirm-button">内容を確認する</button>
</div>


<br><br><br>

<!-- 確認画面（入力値は CF7 の反映機能 [reflection] で自動表示される） -->
<div class="form c-form-confirm js-cf7-confirm" role="group" aria-label="入力内容の確認">

    <div class="c-form__item">
        氏名<br>
        [reflection your-name]
    </div>
    <br><br>

    <div class="c-form__item">
        メールアドレス<br>
        [reflection your-email]
    </div>
    <br><br>

    <div class="c-form__item">
        URL<br>
        [reflection url]
    </div>
    <br><br>

    <div class="c-form__item">
        電話番号<br>
        [reflection tel]
    </div>
    <br><br>

    <div class="c-form__item">
        数値<br>
        [reflection number]
    </div>
    <br><br>

    <div class="c-form__item">
        日付<br>
        [reflection date]
    </div>
    <br><br>

    <div class="c-form__item">
        テキストエリア<br>
        [reflection your-message]
    </div>
    <br><br>

    <div class="c-form__item">
        ドロップダウンメニュー<br>
        [reflection select]
    </div>
    <br><br>

    <div class="c-form__item">
        チェックボックス<br>
        [reflection checkbox "選択なし"]
    </div>
    <br><br>

    <div class="c-form__item">
        ラジオボタン<br>
        [reflection radio]
    </div>
    <br><br>

    <button type="button" class="back_button js-cf7-back-button">修正する</button>
    <br>
    [submit "送信"]
</div>
