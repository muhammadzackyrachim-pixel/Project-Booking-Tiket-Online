<!DOCTYPE html>
<html lang="id">
<head>
    
        <title>Petion(Pesen Tiket Online)</title>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
        <meta name="description">
        <meta name="keyword" content="tiket konser, konser, funrun, jual tiket funrun">
        <link rel="icon" type="image/x-icon" href="/assets/img/logo-protix.png">
    
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="/assets/css/swiper.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="/assets/fontawesome/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    
    <style>
        .border-component{border-width:1px;border-style:solid;border-color:#222;}.border-component.border-bold{border-width:2px;}.border-rounded{border-radius:8rem;}.border-curve{border-radius:0.8rem;}.border-color-primary{border-color:#0f053c !important;}.border-color-primary-darker{border-color:#232136 !important;}.border-color-secondary{border-color:#d38210 !important;}.button{padding:0.6rem 1rem;box-sizing:border-box;border:none;}.button:hover{cursor:pointer;transition:all 0.3s ease;}.button.rounded{border-radius:500px;}.button.mini-rounded{border-radius:5px;}.button.primary-button{background-color:#0f053c;color:#fff;text-decoration:none;border:thin solid #0f053c;}.button.secondary-button{background-color:#d38210;color:#fff;text-decoration:none;border:thin solid #d38210;}.button.white-button{background-color:#fff;color:#000;}.button.button-sm{font-size:0.9rem;}.button.button-outline-white{border:2px solid #fff;color:#fff;text-decoration:none;}.button.button-lg{padding:0.8rem 1.6rem;}@media screen and (max-width:768px){.button{padding:0.4rem 0.8rem;}}*{margin:0;padding:0;box-sizing:border-box;}body{font-family:"Poppins",sans-serif;line-height:1.6;color:#333;display:flex;flex-direction:column;min-height:100vh;overflow-x:hidden;font-display:swap;margin:0;padding:0;width:100%;max-width:100%;}body.modal-open{overflow:hidden;}.notfound-image{width:100%;box-sizing:border-box;aspect-ratio:2.1/1;background-size:cover;background-position:50% 50%;background-repeat:no-repeat;position:absolute;margin-bottom:-1rem;left:0;right:0;bottom:0;}.notfound-wrapper{min-height:42vw;}@media screen and (max-width:768px){body{font-size:0.9rem;}.notfound-image{aspect-ratio:3/1;margin-bottom:-1rem;}.notfound-wrapper{min-height:115vw;}}@media screen and (min-width:769px) and (max-width:992px){.notfound-wrapper{min-height:102vw;}.notfound-image{margin-bottom:-2.2rem;}}@media screen and (min-width:1360px){.notfound-wrapper{min-height:48vw;}}.left-radius{border-top-left-radius:0.4rem;border-bottom-left-radius:0.4rem;}.right-radius{border-top-right-radius:0.4rem;border-bottom-right-radius:0.4rem;}.container{max-width:1100px;margin:0 auto;padding:0 1rem;width:100%;box-sizing:border-box;}.container-lg{width:100%;padding:1rem;box-sizing:border-box;}@media screen and (max-width:1024px){.container{max-width:950px;}}@media screen and (max-width:992px){.container{max-width:720px;}}main{flex-grow:1;}.section{padding-top:0.8rem;}.section .container,.section-header{width:100% !important;box-sizing:border-box !important;overflow:hidden !important;}.section-title{text-align:left;min-height:3.5rem;}.flex-container{display:flex;gap:1rem;flex-wrap:wrap;}.align-item-center{align-items:center;}.flex-container.tight{gap:0.4rem;box-sizing:border-box;}.justify-left{justify-content:left;}.justify-center{justify-content:center;}.justify-right{justify-content:end;}.float-left{float:left;}.float-right{float:right;}@media screen and (max-width:768px){.float-left.mobile-none,.float-right.mobile-none{float:none;display:block;position:relative;}}.clear{clear:both;}.border-bottom{border-bottom:2px solid #ddd;}.card{border-radius:6px;overflow:hidden;box-shadow:5px 20px 20px rgba(0,0,0,0.1);position:relative;min-height:20rem;}.card-no-height{min-height:1px !important;}.d-none{display:none;}.d-block{display:block;width:100%;}@media screen and (max-width:767px){.d-sm-block{display:block;}.d-sm-none{display:none;}.card{min-height:22rem;}.card.m-mini-card{min-height:18rem;}}@media screen and (min-width:767px) and (max-width:992px){.d-md-none{display:none;}}@media screen and (min-width:768px) and (max-width:992px){.card{min-height:22.5rem;}}.x-auto{margin-left:auto;margin-right:auto;}.y-auto{margin-top:auto;margin-bottom:auto;}.bg-dark{background-color:#333;}.bg-transparent{background-color:transparent;}.bg-white{background:#fff;}.bg-payment-select{background-color:rgba(15,5,60,0.1);}.bg-primary{background-color:#0f053c;}.bg-primary.darker{background-color:#232136;}.bg-secondary{background-color:#d38210;}.bg-light{background-color:#fafbff;}.bg-grey{background-color:#e8e9ef;}.bg-danger{background-color:#fb2626;}.stick-bottom{position:absolute;bottom:0rem;left:0;width:100%;}.position-sticky{position:sticky;top:20px;z-index:100;}.card-image{width:100%;background-position:50% 50%;background-size:cover;background-repeat:no-repeat;}.card-image.large{width:100%;height:100%;object-fit:contain;transition:transform 0.3s ease;cursor:pointer;border-radius:16px;position:absolute;top:0;left:0;z-index:0;background-color:#f5f5f5;background-position:50% 50%;background-size:cover;background-repeat:no-repeat;}.card-image.large:hover{transform:scale(1.05);}.event-card{min-height:22.5rem;}@media screen and (max-width:992px){.event-card{min-height:23.5rem;}}.event-card .card-image,.event-card,card-image.large,.payment-card-box .card-image{aspect-ratio:21/9;}.card-image.square{aspect-ratio:1/1;}.card-image.rounded{border-radius:0.5rem;}.modal{overflow-y:auto;background:rgba(40,40,40,0.5);position:fixed;top:0;left:0;right:0;bottom:0;z-index:9999;}.form-control{width:100%;padding:0.8rem;border:1px solid #ddd;border-radius:0.3rem;font-size:1rem;background:#fff;}.form-group{margin:0.6rem 0;}.form-group label{font-weight:bold;}.header{background-color:transparent;padding:0px 0;position:sticky;width:100%;top:0;z-index:1000;transition:background-color 0.5s cubic-bezier(0.4,0,0.2,1),padding 0.35s cubic-bezier(0.4,0,0.2,1),box-shadow 0.25s cubic-bezier(0.4,0,0.2,1);}.header.scrolled{padding:2px 0;background-color:#0f053c;backdrop-filter:blur(10px);box-shadow:0 2px 8px rgba(0,0,0,0.1);}.header .container{display:flex;justify-content:space-between;align-items:center;max-width:1300px;margin:0 auto;padding:0 2rem;}.logo a{text-decoration:none;color:white;}.logo img{height:80px;margin:0.8rem;}@media (max-width:768px){.logo img{height:60px;}}.nav-menu{flex:1;display:flex;justify-content:center;}.nav-menu ul{display:flex;list-style:none;gap:3rem;margin:0;padding:0;}.nav-menu a{color:#fff;text-decoration:none;font-weight:500;transition:color 0.3s ease;text-shadow:-1px -1px 0 #000,1px -1px 0 #000,-1px 1px 0 #000,1px 1px 0 #000;}.nav-menu a:hover{color:#d38210;}.flex-start{display:flex;justify-content:flex-start;align-items:center;}.flex-end{display:flex;justify-content:flex-end;align-items:center;}.hamburger-menu{display:none;cursor:pointer;font-size:1.8rem;color:white;margin-left:1rem;}.hamburger-menu ion-icon{font-size:1.8rem;}.mobile-nav{max-height:0;overflow:hidden;background-color:#0f053c;padding:0 1rem;transition:max-height 0.4s ease,padding 0.4s ease;}.mobile-nav.active{max-height:200px;padding:1rem;}.mobile-nav ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:1rem;align-items:center;text-align:center;}.mobile-nav a{color:white;text-decoration:none;font-size:1rem;transition:color 0.3s;}.mobile-nav a:hover{color:#d38210;}@media (max-width:768px){.header{background-color:#0f053c;padding:0px 0;position:sticky;width:100%;top:0;z-index:1000;transition:background-color 0.3s ease;}.header .container{padding:0 1rem;}.logo img{height:70px;}.nav-menu{display:none;}.hamburger-menu{display:block;font-size:1rem;height:40px;width:40px;display:flex;align-items:center;justify-content:center;margin-left:0.5rem;}.sell-ticket-btn{padding:0.4rem 0.8rem;font-size:1rem;height:40px;display:flex;align-items:center;justify-content:center;}}.container.slider-container{max-width:1450px;margin:0rem auto;padding:0;margin-top:-0.8rem;}.swiper{width:100%;max-width:100%;}.swiper-slide{position:relative;height:auto;overflow:hidden;margin-bottom:2rem;}.swiper-slide.rect{border-radius:0 !important;}.swiper-slide img{width:100%;object-fit:cover;aspect-ratio:21/9;}.w-5{width:5%;box-sizing:border-box;}.flex-container .w-5:not(.button){width:calc(5% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-5{width:5% !important;box-sizing:border-box !important;}.flex-container .w-md-5:not(.button){width:calc(5% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-5{width:5% !important;box-sizing:border-box !important;}.flex-container .w-sm-5:not(.button){width:calc(5% - 0.55rem) !important;box-sizing:border-box !important;}}.w-20{width:20%;box-sizing:border-box;}.flex-container .w-20:not(.button){width:calc(20% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-20{width:20% !important;box-sizing:border-box !important;}.flex-container .w-md-20:not(.button){width:calc(20% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-20{width:20% !important;box-sizing:border-box !important;}.flex-container .w-sm-20:not(.button){width:calc(20% - 0.55rem) !important;box-sizing:border-box !important;}}.w-25{width:25%;box-sizing:border-box;}.flex-container .w-25:not(.button){width:calc(25% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-25{width:25% !important;box-sizing:border-box !important;}.flex-container .w-md-25:not(.button){width:calc(25% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-25{width:25% !important;box-sizing:border-box !important;}.flex-container .w-sm-25:not(.button){width:calc(25% - 0.55rem) !important;box-sizing:border-box !important;}}.w-30{width:30%;box-sizing:border-box;}.flex-container .w-30:not(.button){width:calc(30% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-30{width:30% !important;box-sizing:border-box !important;}.flex-container .w-md-30:not(.button){width:calc(30% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-30{width:30% !important;box-sizing:border-box !important;}.flex-container .w-sm-30:not(.button){width:calc(30% - 0.55rem) !important;box-sizing:border-box !important;}}.w-33{width:33%;box-sizing:border-box;}.flex-container .w-33:not(.button){width:calc(33% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-33{width:33% !important;box-sizing:border-box !important;}.flex-container .w-md-33:not(.button){width:calc(33% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-33{width:33% !important;box-sizing:border-box !important;}.flex-container .w-sm-33:not(.button){width:calc(33% - 0.55rem) !important;box-sizing:border-box !important;}}.w-40{width:40%;box-sizing:border-box;}.flex-container .w-40:not(.button){width:calc(40% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-40{width:40% !important;box-sizing:border-box !important;}.flex-container .w-md-40:not(.button){width:calc(40% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-40{width:40% !important;box-sizing:border-box !important;}.flex-container .w-sm-40:not(.button){width:calc(40% - 0.55rem) !important;box-sizing:border-box !important;}}.w-50{width:50%;box-sizing:border-box;}.flex-container .w-50:not(.button){width:calc(50% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-50{width:50% !important;box-sizing:border-box !important;}.flex-container .w-md-50:not(.button){width:calc(50% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-50{width:50% !important;box-sizing:border-box !important;}.flex-container .w-sm-50:not(.button){width:calc(50% - 0.55rem) !important;box-sizing:border-box !important;}}.w-60{width:60%;box-sizing:border-box;}.flex-container .w-60:not(.button){width:calc(60% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-60{width:60% !important;box-sizing:border-box !important;}.flex-container .w-md-60:not(.button){width:calc(60% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-60{width:60% !important;box-sizing:border-box !important;}.flex-container .w-sm-60:not(.button){width:calc(60% - 0.55rem) !important;box-sizing:border-box !important;}}.w-65{width:65%;box-sizing:border-box;}.flex-container .w-65:not(.button){width:calc(65% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-65{width:65% !important;box-sizing:border-box !important;}.flex-container .w-md-65:not(.button){width:calc(65% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-65{width:65% !important;box-sizing:border-box !important;}.flex-container .w-sm-65:not(.button){width:calc(65% - 0.55rem) !important;box-sizing:border-box !important;}}.w-66{width:66%;box-sizing:border-box;}.flex-container .w-66:not(.button){width:calc(66% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-66{width:66% !important;box-sizing:border-box !important;}.flex-container .w-md-66:not(.button){width:calc(66% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-66{width:66% !important;box-sizing:border-box !important;}.flex-container .w-sm-66:not(.button){width:calc(66% - 0.55rem) !important;box-sizing:border-box !important;}}.w-80{width:80%;box-sizing:border-box;}.flex-container .w-80:not(.button){width:calc(80% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-80{width:80% !important;box-sizing:border-box !important;}.flex-container .w-md-80:not(.button){width:calc(80% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-80{width:80% !important;box-sizing:border-box !important;}.flex-container .w-sm-80:not(.button){width:calc(80% - 0.55rem) !important;box-sizing:border-box !important;}}.w-70{width:70%;box-sizing:border-box;}.flex-container .w-70:not(.button){width:calc(70% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-70{width:70% !important;box-sizing:border-box !important;}.flex-container .w-md-70:not(.button){width:calc(70% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-70{width:70% !important;box-sizing:border-box !important;}.flex-container .w-sm-70:not(.button){width:calc(70% - 0.55rem) !important;box-sizing:border-box !important;}}.w-75{width:75%;box-sizing:border-box;}.flex-container .w-75:not(.button){width:calc(75% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-75{width:75% !important;box-sizing:border-box !important;}.flex-container .w-md-75:not(.button){width:calc(75% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-75{width:75% !important;box-sizing:border-box !important;}.flex-container .w-sm-75:not(.button){width:calc(75% - 0.55rem) !important;box-sizing:border-box !important;}}.w-100{width:100%;box-sizing:border-box;}.flex-container .w-100:not(.button){width:calc(100% - 0.8rem);box-sizing:border-box;}@media screen and (min-width:768px) and (max-width:992px){.w-md-100{width:100% !important;box-sizing:border-box !important;}.flex-container .w-md-100:not(.button){width:calc(100% - 0.6rem) !important;box-sizing:border-box !important;}}@media screen and (max-width:767px){.w-sm-100{width:100% !important;box-sizing:border-box !important;}.flex-container .w-sm-100:not(.button){width:calc(100% - 0.55rem) !important;box-sizing:border-box !important;}}.m-1{margin:1rem;}.mt-1{margin-top:1rem;}.mr-1{margin-right:1rem;}.mb-1{margin-bottom:1rem;}.ml-1{margin-left:1rem;}.mx-1{margin-left:1rem;margin-right:1rem;}.my-1{margin-top:1rem;margin-bottom:1rem;}@media screen and (max-width:768px){.m-sm-1{margin:1rem !important;}.mt-sm-1{margin-top:1rem !important;}.mr-sm-1{margin-right:1rem !important;}.mb-sm-1{margin-bottom:1rem !important;}.ml-sm-1{margin-left:1rem !important;}.mx-sm-1{margin-left:1rem !important;margin-right:1rem !important;}.my-sm-1{margin-top:1rem !important;margin-bottom:1rem !important;}}.p-1{padding:1rem;}.pt-1{padding-top:1rem;}.pr-1{padding-right:1rem;}.pb-1{padding-bottom:1rem;}.pl-1{padding-left:1rem;}.px-1{padding-left:1rem;padding-right:1rem;}.py-1{padding-top:1rem;padding-bottom:1rem;}@media screen and (max-width:768px){.p-sm-1{padding:1rem !important;}.pt-sm-1{padding-top:1rem !important;}.pr-sm-1{padding-right:1rem !important;}.pb-sm-1{padding-bottom:1rem !important;}.pl-sm-1{padding-left:1rem !important;}.px-sm-1{padding-left:1rem !important;padding-right:1rem !important;}.py-sm-1{padding-top:1rem !important;padding-bottom:1rem !important;}}.m-2{margin:2rem;}.mt-2{margin-top:2rem;}.mr-2{margin-right:2rem;}.mb-2{margin-bottom:2rem;}.ml-2{margin-left:2rem;}.mx-2{margin-left:2rem;margin-right:2rem;}.my-2{margin-top:2rem;margin-bottom:2rem;}@media screen and (max-width:768px){.m-sm-2{margin:2rem !important;}.mt-sm-2{margin-top:2rem !important;}.mr-sm-2{margin-right:2rem !important;}.mb-sm-2{margin-bottom:2rem !important;}.ml-sm-2{margin-left:2rem !important;}.mx-sm-2{margin-left:2rem !important;margin-right:2rem !important;}.my-sm-2{margin-top:2rem !important;margin-bottom:2rem !important;}}.p-2{padding:2rem;}.pt-2{padding-top:2rem;}.pr-2{padding-right:2rem;}.pb-2{padding-bottom:2rem;}.pl-2{padding-left:2rem;}.px-2{padding-left:2rem;padding-right:2rem;}.py-2{padding-top:2rem;padding-bottom:2rem;}@media screen and (max-width:768px){.p-sm-2{padding:2rem !important;}.pt-sm-2{padding-top:2rem !important;}.pr-sm-2{padding-right:2rem !important;}.pb-sm-2{padding-bottom:2rem !important;}.pl-sm-2{padding-left:2rem !important;}.px-sm-2{padding-left:2rem !important;padding-right:2rem !important;}.py-sm-2{padding-top:2rem !important;padding-bottom:2rem !important;}}.m-3{margin:3rem;}.mt-3{margin-top:3rem;}.mr-3{margin-right:3rem;}.mb-3{margin-bottom:3rem;}.ml-3{margin-left:3rem;}.mx-3{margin-left:3rem;margin-right:3rem;}.my-3{margin-top:3rem;margin-bottom:3rem;}@media screen and (max-width:768px){.m-sm-3{margin:3rem !important;}.mt-sm-3{margin-top:3rem !important;}.mr-sm-3{margin-right:3rem !important;}.mb-sm-3{margin-bottom:3rem !important;}.ml-sm-3{margin-left:3rem !important;}.mx-sm-3{margin-left:3rem !important;margin-right:3rem !important;}.my-sm-3{margin-top:3rem !important;margin-bottom:3rem !important;}}.p-3{padding:3rem;}.pt-3{padding-top:3rem;}.pr-3{padding-right:3rem;}.pb-3{padding-bottom:3rem;}.pl-3{padding-left:3rem;}.px-3{padding-left:3rem;padding-right:3rem;}.py-3{padding-top:3rem;padding-bottom:3rem;}@media screen and (max-width:768px){.p-sm-3{padding:3rem !important;}.pt-sm-3{padding-top:3rem !important;}.pr-sm-3{padding-right:3rem !important;}.pb-sm-3{padding-bottom:3rem !important;}.pl-sm-3{padding-left:3rem !important;}.px-sm-3{padding-left:3rem !important;padding-right:3rem !important;}.py-sm-3{padding-top:3rem !important;padding-bottom:3rem !important;}}.m-4{margin:4rem;}.mt-4{margin-top:4rem;}.mr-4{margin-right:4rem;}.mb-4{margin-bottom:4rem;}.ml-4{margin-left:4rem;}.mx-4{margin-left:4rem;margin-right:4rem;}.my-4{margin-top:4rem;margin-bottom:4rem;}@media screen and (max-width:768px){.m-sm-4{margin:4rem !important;}.mt-sm-4{margin-top:4rem !important;}.mr-sm-4{margin-right:4rem !important;}.mb-sm-4{margin-bottom:4rem !important;}.ml-sm-4{margin-left:4rem !important;}.mx-sm-4{margin-left:4rem !important;margin-right:4rem !important;}.my-sm-4{margin-top:4rem !important;margin-bottom:4rem !important;}}.p-4{padding:4rem;}.pt-4{padding-top:4rem;}.pr-4{padding-right:4rem;}.pb-4{padding-bottom:4rem;}.pl-4{padding-left:4rem;}.px-4{padding-left:4rem;padding-right:4rem;}.py-4{padding-top:4rem;padding-bottom:4rem;}@media screen and (max-width:768px){.p-sm-4{padding:4rem !important;}.pt-sm-4{padding-top:4rem !important;}.pr-sm-4{padding-right:4rem !important;}.pb-sm-4{padding-bottom:4rem !important;}.pl-sm-4{padding-left:4rem !important;}.px-sm-4{padding-left:4rem !important;padding-right:4rem !important;}.py-sm-4{padding-top:4rem !important;padding-bottom:4rem !important;}}.m-5{margin:5rem;}.mt-5{margin-top:5rem;}.mr-5{margin-right:5rem;}.mb-5{margin-bottom:5rem;}.ml-5{margin-left:5rem;}.mx-5{margin-left:5rem;margin-right:5rem;}.my-5{margin-top:5rem;margin-bottom:5rem;}@media screen and (max-width:768px){.m-sm-5{margin:5rem !important;}.mt-sm-5{margin-top:5rem !important;}.mr-sm-5{margin-right:5rem !important;}.mb-sm-5{margin-bottom:5rem !important;}.ml-sm-5{margin-left:5rem !important;}.mx-sm-5{margin-left:5rem !important;margin-right:5rem !important;}.my-sm-5{margin-top:5rem !important;margin-bottom:5rem !important;}}.p-5{padding:5rem;}.pt-5{padding-top:5rem;}.pr-5{padding-right:5rem;}.pb-5{padding-bottom:5rem;}.pl-5{padding-left:5rem;}.px-5{padding-left:5rem;padding-right:5rem;}.py-5{padding-top:5rem;padding-bottom:5rem;}@media screen and (max-width:768px){.p-sm-5{padding:5rem !important;}.pt-sm-5{padding-top:5rem !important;}.pr-sm-5{padding-right:5rem !important;}.pb-sm-5{padding-bottom:5rem !important;}.pl-sm-5{padding-left:5rem !important;}.px-sm-5{padding-left:5rem !important;padding-right:5rem !important;}.py-sm-5{padding-top:5rem !important;padding-bottom:5rem !important;}}h1{font-size:2.7rem;}@media screen and (max-width:480px){h1{font-size:2.5rem;}}h2{font-size:2.2rem;}@media screen and (max-width:480px){h2{font-size:2rem;}}h3{font-size:1.7rem;}@media screen and (max-width:480px){h3{font-size:1.5rem;}}h4{font-size:1.2rem;}@media screen and (max-width:480px){h4{font-size:1rem;}}h5{font-size:0.7rem;}@media screen and (max-width:480px){h5{font-size:0.5rem;}}h6{font-size:0.2rem;}@media screen and (max-width:480px){h6{font-size:0rem;}}.text-center{text-align:center;}.text-right{text-align:right;}.text-left{text-align:left;}.text-bold{font-weight:bold;}.font-primary{color:#0f053c;}.font-secondary{color:#d38210;}.font-danger{color:#d30404;}.font-white{color:#fff;}.font-light{color:#d3d3d3;}.font-black{color:#000;}.small-text{font-size:0.9rem;}.big-text{font-size:1.4rem;}@media screen and (max-width:480px){.small-text{font-size:0.8rem;}.big-text{font-size:1.3rem;}}
    </style>
    <style>
        #namaTiket {
            color: #ffffff;        
            opacity: 1 !important;           
            font-weight: 500;
        }

        #total {
            color: #ffffff;
            font-weight: bold;
        }
    </style>

    <style>
        .header {
            background-color: #0f053c !important;
            padding: 0px 0;
            position: sticky;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: background-color 0.3s ease;
        }       
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="/">
                    
                        <img src="tiket.jpg" alt="ABC">
                    
                </a>
            </div>

            <nav class="nav-menu">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="event.php">Event</a></li>
                    <li><a href="about.php">About Us</a></li>
                </ul>
            </nav>

            <div class="flex-end">
                <a class="button rounded secondary-button" href="checkout.php">Buy Your Ticket</a>
                <div class="hamburger-menu">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>

        <div class="mobile-nav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="event.php">Event</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </div>
    </header>
    <main>


        <section class="section" id="event-slider">
            <div class="container slider-container">
            
                <div class="swiper">
                    <div class="swiper-wrapper">
                        
                            <div class="swiper-slide rect">
                                <img src="background.jpg" fetchpriority="high" decoding="async" alt="manpower">
                            </div>
                    </div>
                </div>
            
            </div>
        </section>

        

       
    <section class="section">
            <div class="container">
                <h1 class="section-title mb-1 text-bold font-primary">All Events</h1>
                <div class="flex-container">
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="booking.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='booking.php'">Tesya Fest Vol 3</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        PRPP SEMARANG
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            11 April 2026
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                        <div style="font-size: 9pt; font-weight: normal;">Start From</small></div>
                                        50.000
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">RI Night 2026</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Lapangan Ahmad Yani Semarang
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            18 Januari 2026
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                        <div style="font-size: 9pt; font-weight: normal;">Start From</small></div>
                                        100.000
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Fun 5K</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            20 Februari 2026
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Valentimes Nightrun</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            14 Februari 2026
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold">Beli Tiket</a>
                        </div>
                    </div>
                    
                    
                    
                    
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); filter: grayscale(1); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Fisiphoria 2025</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            15 November 2025
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold" style="background: rgb(120, 120, 120); border-color: rgb(120, 120, 1);">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); filter: grayscale(1); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Liveproject 2025</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            12 November 2025
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold" style="background: rgb(120, 120, 120); border-color: rgb(120, 120, 1);">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); filter: grayscale(1); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Harmoniku 2025</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            16 November 2025
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold" style="background: rgb(120, 120, 120); border-color: rgb(120, 120, 1);">Beli Tiket</a>
                        </div>
                    </div>
                    
                    <div class="card event-card w-25 w-sm-100 w-md-50">
                        <a href="bookingcs.php">
                            <div class='card-image lazy' style='background-image: url(/assets/img/banner-lazyload.webp); filter: grayscale(1); cursor: pointer;'></div>
                        </a>
                        <div class="p-1 d-block">
                            <h4 style="cursor: pointer;" class="font-primary" onclick="window.location.href='bookingcs.php'">Capytal 2025</h4>
                        </div>

                        <div class="stick-bottom d-block">
                            <a href="bookingcs.php" class="font-black" style="text-decoration: none;">
                                <div class="p-1">
                                    <p><i class="fa-solid fa-location-dot"></i>
                                    
                                        <span style="color: black; text-decoration: none;">
                                    
                                    
                                        Coming Soon
                                    
                                    
                                        </span>
                                    
                                    </p>
                                    <p><i class="fa-solid fa-calendar"></i>
                                        
                                            22 November 2025
                                        
                                    </p>

                                    <h4 class="d-block text-center w-100 text-bold mt-1 font-primary">
                                        
                                            To Be Announced
                                        
                                    </h4>
                                </div>
                            </a>

                            <a href="bookingcs.php" class="d-block button button-primary w-100 text-center primary-button text-bold" style="background: rgb(120, 120, 120); border-color: rgb(120, 120, 1);">Beli Tiket</a>
                        </div>
                    </div>
                
                </div>

                <div class="flex-container mt-2">
                    
                </div>
            </div>
        </section>
    

    
    
        </main>
        <footer class="p-1 mt-1 bg-primary font-white">
        <div class="container py-1">
            <div class="flex-container small-text">
                <div class="w-33 w-sm-100">
                    <h4 class="font-secondary mb-1">Contact Us</h4>
                    <p>
                        <i class="fa-solid fa-phone"></i>
                        <a aria-label="Whatsapp" target="_blank" rel="noopener noreferrer" style="color: white; text-decoration: none;">
                            08123456789
                        </a>
                    </p>
                    <p>
                        <i class="fa-solid fa-envelope"></i>
                        <a aria-label="Email" style="color: white; text-decoration: none;">
                            rzackyy@gmail.com
                        </a>
                    </p>
                    <p></p>
                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        <a aria-label="Alamat Rumah Saya" style="color: white; text-decoration: none;" target="_blank" rel="noopener noreferrer">
                            Head Office: Jl. Bulustalan No. 4, Semarang Tengah, Kota Semarang, Jawa Tengah
                        </a>
                    </p>
                </div>
              
                <div class="w-33 w-sm-50">
                    <h4 class="font-secondary mb-1">Information</h4>
                    <p><a aria-label="FAQ" class="font-white" style="text-decoration: none;" href="">FAQ</a></p>
                    <p><a aria-label="ToS" class="font-white" style="text-decoration: none;" href="">Terms and Condition</a></p>
                    <p><a aria-label="Privacy" class="font-white" style="text-decoration: none;" href="">Privacy</a></p>
                </div>
            </div>

            <div class="mt-1">
                <div class="float-left">
                    <p>© 2026 All rights reserved.</p>
                </div>

                <div class="clear"></div>
            </div>
        </div>
    </footer>
    </body>
</html>


