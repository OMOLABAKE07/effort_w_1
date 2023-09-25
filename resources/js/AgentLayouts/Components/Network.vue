<template>
    <div>
        <div id="no-network">
            You Are Currently Offline
        </div>
        <div id="network">
            Online
        </div>
    </div>
</template>
<script>
export default {
    data: function () {
        return {
            networkStatus : false,
        }
    },
     mounted: function() {
        document.body.ononline = function (){
                document.getElementById('network').style.display = 'block'
                document.getElementById('no-network').style.display = 'none'
                document.getElementById('no-network').style.zIndex = '-5'
            setTimeout(function () {
                document.getElementById('network').style.display = 'none'
                document.getElementById('no-network').style.display = 'none'
            }, 3000)
        }
        document.body.onoffline = function (){
            document.getElementById('no-network').style.display = 'block'
            document.getElementById('network').style.display = 'none'
            document.getElementById('network').style.zIndex = '-5'
        }

        setTimeout(function () {
                document.getElementById('network').style.display = 'none'
                document.getElementById('no-network').style.display = 'none'
            }, 3000)
    },
    
}
</script>
<style scoped>
div{
    box-sizing: border-box;
    padding: 20px;
    text-align: center;
    height: 60px;
    color: #fff;
    position : fixed;
    width: 15%;
    z-index: 1;
    top: 65px;
    right: 30px;
    transition: .5s ease-in-out;
}
#network{
    background: rgb(0, 135, 90);
    border-radius: 7px;
}
#no-network{
    background: rgb(222, 53, 11);
    border-radius: 7px;
}

</style>