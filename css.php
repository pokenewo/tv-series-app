<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Iceland&display=swap');
    *{
        padding: 0;
        margin: 0;
        outline: none;
        box-sizing: border-box;
    }

    body{
        background: url("../img/beautiful-night-sky-with-shiny-stars.jpg");
        object-fit: cover;
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
        font-family: "Poppins", sans-serif;
    }

    /* header */

    header{
        background-color: transparent;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 15px 15px 0px 15px;
    }

    .head-tit{
        padding: 0px 0px 10px 0px;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 0.5px solid black;
        color: #E1EEBC;
    }

    .titre-head{
        font-size: 50px;
        text-align: center;
        font-weight: bold;
        color: #E1EEBC;
    }

    .titre-head span{
        color: #94B4C1;
        font-size: 60px;
    }

    .div-title-head{
        width: 25%;
        display: flex;
        align-items: center;
        justify-content: center; 
    }

    .div-title-head::before{
        content: '';
        position: absolute;
        top: 90;
        left: 60;
        height: 5px;
        width: 0%;
        background-color: #94B4C1;
        transition: 0.2s;
    } 

    .div-title-head:hover::before{
        width: 19%;
    }

    .head-btn{
        width: 25%;
        display: flex;
        justify-content: center;

    }

    .head-tit a{
        color: #E1EEBC;

        text-decoration: none;
    }

    .btn-connexion-head{
        padding: 15px 20px;
        background-color: transparent;
        backdrop-filter: blur(25px);
        border-radius: 6px;
        transition: 0.2s;
        font-weight: 500;
    }

    .btn-connexion-head:hover{
        background-color: #94B4C1;
    }

    .btn-connexion-head:hover{
        transform: scale(1.2) rotate(1deg);
    }

    .head-list{
        justify-content: center;
        width: 100%;
        display: flex;
    }

    .head-list a{
        text-decoration: none;
        color: #E1EEBC;

    }

    .head-list ul{
        display: flex;
        justify-content: center;
        align-items: center;
        list-style: none;
        width: 60%;
        transition: 0.2s;
        color: #E1EEBC;

    }

    .head-list ul li{
        color: #E1EEBC;
        margin: 5px 15px;
        border-radius: 6px;
        padding: 15px 5px;
        transition: 0.3s;
    }

    .head-list ul li a{
        padding: 15px 0px;
    }

    .head-list ul li:hover{
        background-color: #94B4C1;
        transform: scale(1.1) rotate(1deg);
    }

    .head-list ul li:last-child{
        border-right: none;

    }

    .head-recherche{
        width: 50%;
        text-align: center;
    }

    .head-recherche input{
        width: 55%;
        padding: 7px;
        border-radius: 6px;
        border: none;
        font-size: 17px;
    }

    .head-recherche i{
        font-size: 20px;
        color: #E1EEBC;
    }

    .head-recherche button{
        margin-left: 5px;
        background-color: transparent;
        border: none;
        padding: 5px;
        justify-content: center;
        align-items: center;
        transition: 0.2s;
    }

    .head-recherche button:hover{
        transform: scale(1.2);
    }

    .name-head{
        font-family: "Iceland", sans-serif;
        margin-right: 30px;
        width: 40%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 25px;
        text-decoration: underline;
    }

    /* ----------- */ 

    /* Footer */

    footer{
        background-color: transparent;
        backdrop-filter: blur(25px);
        border-top: 1px solid black;
        color: #E1EEBC;
        position: absolute;
        bottom: 0px;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 5px;
    }

    .footer-name{
        margin-right: 25px;
        font-weight: 500;
    }

    .footer-link{
        margin-left: 25px;
        font-weight: 500;
    }

    .footer-link a{
        text-decoration: none;
        transition: 0.2s;
        color: #E1EEBC;
    }

    .footer-link a:hover{
        color: blue;
    }
    /* ------- */

    /* Formulaire connexion */

    #container{
        height: 500px;
        margin-top: 10px;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .victus{
        background-color: transparent;
        backdrop-filter: blur(25px);
        width: 350px;
        height: 300px;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        position: relative;
        border-radius: 6px;
        border: 1px solid #E1EEBC;
    }

    .title-form{
        margin-bottom: 25px;
    }

    .form-group{
        width: 100%;
        padding: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .form-group input{
        padding: 5px;
        margin: 15px 0;
        width: 90%;
        border: none;
        border-radius: 6px;

    }

    .btn-form{
        padding: 10px;
        width: 50%;
        margin-top: 15px;
        background-color: transparent;
        font-weight: 500;
        transition: 0.2s;
        cursor: pointer;
        border: 1px solid transparent;
        background-color: transparent;
        border-radius: 6px;
        color: white;
    }

    .btn-form:hover{
        transform: scale(1.2);
        border: 1px solid #94B4C1;
        background-color: #94B4C1;
    }

    .error-message{
            position: absolute;
            top: -20%;
            width: 100%;
            height: 50px;
            margin-bottom: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: transparent;
            backdrop-filter: blur(20px);
            color: white;
            border: solid 1px #E1EEBC;
            border-radius: 6px;
            opacity:0;
            transition: 0.2s;
    }

    /* ----- cart home.php ----- */
    
    .div-cart{
    width: 400px;
    height: 150px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    border-radius: 10px;
    backdrop-filter: blur(20px);
    color: white;
    transition: 0.2s;
    }   

    .div-cart:hover{
        background-color: #94B4C1;
        transform: scale(1.1) rotate(0.5deg);
    }

    .div-img-cart{
        position: absolute;
        left: 0;
        width: 35%;
        height: 150px;
        border-radius: 10px;
    }

    .div-img-cart img{
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px 0px 0 10px;
    }

    .div-text-cart{
    position: absolute;
    right: 0;
    height: 150px;
    width: 65%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    border-radius: 0 10px 10px 0;
    }

    .div-text-cart p{
        border-radius: 0 10px 0 0;
        width: 100%;
        height: 40px;
        padding: 5px;
        font-weight: 500;
        background-color: transparent;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .div-text-cart p span {
        width: 25%;
    }

    .text-cart{
        border-top: 0.5px solid black;
        height: 110px;
        width: 100%;
        padding: 5px;
        overflow-y: scroll;
        background-color: transparent;
    }

    .div-btn-cart{
        width: 100%;
        height: 30px;
        border-top: 0.5px solid black ;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 0 0 10px 0;
    }


    .btn-cart{
        width: 100%;
        height: 25px;
        border-top: 0.5px solid black ;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 0 0 10px 0;
        text-decoration: none;
        background-color: transparent;
    }

    .btn-cart i{
        transition: 0.2s;
        padding: 2px;
        color: white;
    }

    .btn-cart i:hover{
        transform: rotate(360deg);
    }


    .container-div-cart{
        background-color: transparent;
        backdrop-filter: blur(20px);
        width: 90%;
        height: 500px;
        padding: 40px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 50px;
        overflow:scroll ;
    }

    .add-cart{
        padding: 40px 100px;
        display: flex;
        color: black;
        text-decoration: none;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        transition: 0.2s;
        background-color: rgba(255, 255, 255, 0.5);
        font-size: 35px;
    }

    .add-cart:hover{
        background-color: rgba(255, 255, 255, 1);
        transform: scale(1.1) rotate(0.5deg);
    }

    .edit-home{
        background-color: rgba(255, 255, 255, 0.5);
        color: black;
        padding: 6px;
        border-radius: 10px;
        font-size: 14px;
        text-decoration: none;
        transition: 0.2s;
    }

    .edit-home:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    .supp-home{
        background-color: rgba(255, 255, 255, 0.5);
        color: black;
        padding: 6px;
        border-radius: 10px;
        font-size: 14px;
        text-decoration: none;
        transition: 0.2s;
    }

    .supp-home:hover{
        background-color: rgba(255, 255, 255, 1);
    }
    
    /* info-series.php */

    .div-info-serie{
        background-color: transparent;
        backdrop-filter: blur(20px);
        width: 90%;
        height: 50%;
        display: flex;
        justify-content: center;
        border-radius: 10px;
        border: solid 1px #E1EEBC;
        color: #E1EEBC;

    }

    .div-img-serie{
        width: 40%;
        height: 100%;
        border-radius: 10px 0 0 10px;


    }

    .div-img-serie img{
        width: 100%;
        object-fit: cover;
        height: 100%;
        border-radius: 10px 0 0 10px;
    }

    .div-text-serie{
        width: 60%;
        padding: 10px;
        border-radius: 0px 10px 10px 0px;
    }

    .div-text-serie h3{
        text-align: center;
        font-size: 40px;
        margin-bottom: 10px;
    }

    .div-type{
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 100px;
        margin-bottom: 25px;
    }

    .div-text-serie p{
        height: 110px;
        color: #E1EEBC;
        border: 1px solid #94B4C1;
        overflow-y: scroll;  
        padding: 5px;
        border-radius: 10px;      
    }


    .div-saison{
        background-color: transparent;
        backdrop-filter: blur(20px);
        width: 90%;
        display: flex;
        flex-direction: row;
        justify-content: flex-start;
        align-items: center;
        height: 200px;
        gap: 40px;
        overflow-y: hidden;
        border-radius: 10px;
        overflow-x: auto;
        padding: 10px 35px;
        white-space: nowrap;
        border: solid 1px #94B4C1;
    }

    .direc-btn{
        width: 3%;
        height: 40px;
        background-color: #94B4C1;
        border: none;
        border-radius: 10px;
        transition: 0.2s;
        cursor: pointer;
    }

    .direc-btn:hover{
        transform: scale(1.2);
    }

    .container-div-saison{
        background-color: red;
        width :90%;
        height: 225px;
        display: flex;
        border-radius: 10px;
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        justify-content: space-evenly;
        align-items: center;
        margin-top: 20px;

    }

    .div-saison-cart{

        background-color: transparent;
        border: 1px solid #94B4C1;
        width: 400px;
        height: 100px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 10px;
        color: #E1EEBC;
        overflow: hidden;
        flex-shrink: 0;
        transition: 0.2s;

    }

    .div-saison-img{
        width: 40%;
        height: 100px;
        border-radius: 10px 0 0 10px;
    }

    .div-saison-img img{
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px 0 0 10px;
    }

    .div-saison-text{
        width: 45%;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
    }

    .btn-div-saison-cart{
        width: 15%;
        height: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        font-size: 25px;
        border-radius: 0 10px 10px 0;
        background-color: #94B4C1;
        color: black;
        transition: 0.2s;
    }


    .btn-div-saison-cart:hover{
        background-color: #b9e0f0;
    }

    .div-saison-cart:hover{
        transform: scale(1.1);

    }

    .add-saison{
        background-color: rgba(255, 255, 255, 0.5);
        padding: 25px 100px;
        border: none;
        border-radius: 10px;
        color: black;
        text-decoration: none;
        font-size: 25px;
        transition: 0.2s;
    }

    .add-saison:hover{
        background-color: rgba(255, 255, 255, 1);
        transform: scale(1.1);
    }

    .edit-saison{
        background-color: rgba(255, 255, 255, 0.5);
        padding: 4px;
        margin-left: 10px;
        color: black;
        transition: 0.2s;
        border-radius: 10px;
    }

    .edit-saison:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    .supp-saison{
        background-color: rgba(255, 255, 255, 0.5);
        padding: 4px;
        color: black;
        transition: 0.2s;
        border-radius: 10px;
    }

    .supp-saison:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    /* info-saison.php */

    .container-saison{
        color: #E1EEBC;
        border-right: 1px solid #b9e0f0;
        border-radius: 10px 0 0 0;
        width: 100%;
        padding: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 75px;
    }

    .container-saison div img{
        border-radius: 10px;
    }

    .info-saison-container{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border-radius: 10px;
        width: 90%; 
        height: 425px;  
        display: flex;
        border: 1px solid #94B4C1;
    }

    .div-info-saison-act{
        width: 50%;
        height:  100%;
    }

    .div-cart-act{
        flex-shrink: 0;
        width: 230px;
        border-radius: 10px;
        height: 200px;
        padding: 10px;
        border: 1px solid #94B4C1;
        color: #E1EEBC;
    }

    .div-cart-act img{
        object-fit: cover;
        border-radius: 10px;
        width: 100%;
        height: 85%;
        margin-bottom: 5px;
    }

    .div-cart-act p{
        height: 15%;
        font-weight: 500;
        width: 100%;
        text-align: center;
    }

    .div-info-act{
        border-radius: 0 0 0 10px;
        width: 90%;
        height: 225px;
        padding: 5px 15px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        overflow-y: hidden;
        overflow-x: auto;
        flex-direction: row;
        white-space: nowrap;
        gap: 20px;
    }



    .cart-episode{
        background-color: transparent;
        border-radius: 10px;
        width: 100%;
        display: flex;
        border: 1px solid #94B4C1;
        color: #E1EEBC;
        transition: 0.2s;
    }

    .cart-episode:hover{
        transform: scale(1.01);
    }

    .cart-episode div{
        width: 90%;
    }

    .cart-episode div span{
        font-weight: 500;
        padding-left: 5px;
        border-radius: 0 10px 0 0;
    }

    .btn-to-episode{
        width: 10%;
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        background-color: #b9e0f0;
        color: black;
        border-radius: 10px 0 0 10px;
    }

    .cart-episode div p {
        border-radius: 0 0 10px 0;
        padding: 5px;
    }

    .div-cart-episode{
        border-radius: 0 10px 10px 0;
        width: 100%;
        overflow-y: scroll;
        padding: 10px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .div-info-act-btn{
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        border-right: 1px solid #b9e0f0;
        border-radius: 0 0 0 10px;
    }

    .add-act{
        padding: 60px;
        background-color: rgba(255, 255, 255, 0.5);
        color: black;
        font-size: 30px;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .add-act:hover{
        background-color: rgba(255, 255, 255, 1);
        transform: scale(1.1);
    }

    .add-epi{
        background-color: rgba(255, 255, 255, 0.5);
        color: black;
        width: 90%;
        margin-left: 5%;
        text-decoration: none;
        height: 50px;
        border-radius: 10px;
        border: none;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: 0.2s;
    }

    .add-epi:hover{
        background-color: rgba(255, 255, 255, 1);
        transform: scale(1.1);
    }

    /* info-episode.php */
    
    .div-real-btn{
        background-color: transparent;
        width: 60%;
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        border: 1px solid #b9e0f0;
        border-radius: 10px;
    }

    .div-real{
        border-radius: 0 0 0 10px;
        width: 90%;
        height: 225px;
        padding: 5px 15px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        overflow-y: hidden;
        overflow-x: auto;
        flex-direction: row;
        white-space: nowrap;
        gap: 40px;
    }

    .info-episode{
        background-color: transparent;
        width: 80%;
        color: #E1EEBC;
        border: 1px solid #b9e0f0;
        border-radius: 10px;
        backdrop-filter: blur(20px);
        height: 400px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column  ;
        gap: 40px;
    }

    .div-epi{
        padding: 15px;
        border: none;
        width: 60%;
        border-radius: 10px;
        border: 1px solid #b9e0f0;
        background-color: transparent;
    }

    .div-epi p{
        overflow-y: scroll;
    }

    .add-real{
        color: black;
        text-decoration: none;
        background-color: rgba(255, 255, 255, 0.5);
        padding: 55px;
        transition: 0.2s;
        border-radius: 10px;
        font-size: 35px;
        border: none;
    }

    .add-real:hover{
        background-color: rgba(255, 255, 255, 1);
        transform: scale(1.1);
    }

    .act-real-edit{
        margin-left: 15px;
        padding: 2px;
        background-color: rgba(255, 255, 255, 0.5);
        border: none;
        border-radius: 10px;
        font-size: 14px;
        transition: 0.2s;
        color: black;
    }

    .act-real-edit:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    .act-real-supp{
        padding: 2px;
        background-color: rgba(255, 255, 255, 0.5);
        border: none;
        border-radius: 10px;
        font-size: 14px;
        transition: 0.2s;
        color: black;
    }

    .act-real-supp:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    .edit-episode{
        background-color: rgba(255, 255, 255, 0.5);
        padding: 2px;
        font-size: 14px;
        color: black;
        border-radius: 10px;
        border: none;
        transition: 0.2s;
        margin-left: 25px;
    }

    .edit-episode:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    .supp-episode{
        background-color: rgba(255, 255, 255, 0.5);
        padding: 2px;
        color: black;
        text-decoration: none;
        border-radius: 10px;
        transition: 0.2s;
    }

    .supp-episode:hover{
        background-color: rgba(255, 255, 255, 1);
    }

    /* formulaire-saison */

    .form-add-saison{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        border-radius: 10px;
        height: 350px;
        width: 30%;
        padding: 10px;
        color: white;
    }

    .form-add-saison h2{
        width: 100%;
        text-align: center;
        margin-bottom: 25px;
    }


    .form-add-saison div{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .form-add-saison div input{
        width: 100%;
        margin-bottom: 25px;
        padding: 10px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
    }
    
    .form-add-saison button{
        width: 50%;
        margin-left: 25%;
        padding: 10px 10px;
        font-weight: 500;
        font-size: 15px;
        border: none;
        border-radius: 10px;
        color: white;
        background-color: transparent;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-add-saison button:hover{
        background-color: #94B4C1;
        transform: scale(1.1);
    }

    /* formulaire acteur */

    .form-add-acteur{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        border-radius: 10px;
        height: 300px;
        width: 30%;
        padding: 10px;
        color: white;
    }

    .form-add-acteur h2{
        width: 100%;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-add-acteur div{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .form-add-acteur div input{
        width: 100%;
        margin-bottom: 25px;
        padding: 10px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
    }

    .form-add-acteur button{
        width: 50%;
        margin-left: 25%;
        padding: 10px 10px;
        font-weight: 500;
        font-size: 15px;
        border: none;
        border-radius: 10px;
        color: white;
        background-color: transparent;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-add-acteur button:hover{
        background-color: #94B4C1;
        transform: scale(1.1);
    }

    /* formulaire episode */ 

    .form-add-episode{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        border-radius: 10px;
        height: 350px;
        width: 30%;
        padding: 10px;
        color: white;
    }

    .form-add-episode h2{
        width: 100%;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-add-episode div{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .form-add-episode div input{
        width: 100%;
        margin-bottom: 25px;
        padding: 10px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
    }

    .form-add-episode button{
        width: 50%;
        margin-left: 25%;
        padding: 10px 10px;
        font-weight: 500;
        font-size: 15px;
        border: none;
        border-radius: 10px;
        color: white;
        background-color: transparent;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-add-episode button:hover{
        background-color: #94B4C1;
        transform: scale(1.1);
    }

    /* formulaire ajouter serie */
    
    .form-add-serie{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        border-radius: 10px;
        height: 470px;
        width: 30%;
        padding: 10px;
        color: white;
    }

    .form-add-serie h2{
        width: 100%;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-add-serie div{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .div-form-add-serie{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .div-form-add-serie div{
        display: flex;
        justify-content: center;
        align-content: none;
        flex-direction: row;
        gap: 20px;
    }

    .div-form-add-serie div select{
        padding: 5px;
        border: none;
        border-radius: 10px;
    }



    .div-form-add-serie input{
        width: 100%;
        margin-bottom: 25px;
        padding: 10px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
    }

    .form-add-serie button{
        width: 50%;
        margin-left: 25%;
        padding: 10px 10px;
        font-weight: 500;
        font-size: 15px;
        border: none;
        border-radius: 10px;
        color: white;
        background-color: transparent;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-add-serie button:hover{
        background-color: #94B4C1;
        transform: scale(1.1);
    }

    /* formulaire realisateur */

    .form-add-real{
        background-color: transparent;
        backdrop-filter: blur(20px);
        border: 1px solid #E1EEBC;
        border-radius: 10px;
        height: 300px;
        width: 30%;
        padding: 10px;
        color: white;
    }

    .form-add-real h2{
        width: 100%;
        text-align: center;
        margin-bottom: 25px;
    }

    .form-add-real div{
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding: 10px;
    }

    .form-add-real div input{
        width: 100%;
        margin-bottom: 25px;
        padding: 10px;
        font-size: 15px;
        border-radius: 10px;
        border: none;
    }

    .form-add-real button{
        width: 50%;
        margin-left: 25%;
        padding: 10px 10px;
        font-weight: 500;
        font-size: 15px;
        border: none;
        border-radius: 10px;
        color: white;
        background-color: transparent;
        cursor: pointer;
        transition: 0.2s;
    }

    .form-add-real button:hover{
        background-color: #94B4C1;
        transform: scale(1.1);
    }






</style>