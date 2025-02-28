@includeIf('common.header', ['title' => 'Home']) 

<style type="text/css">

	.mycontainer{
		height: 50vh;
		justify-content: center;
		align-items: center;
		display: flex;
	}

	.my-button{
		padding: 10px 12px;
		font-size: 25px;
		background-color: pink;
	}
</style>

<div class="mycontainer">
	<h1>Welcome to Laravel 11</h1>
	<br/>
	<!-- <button class="my-button">My Button</button> -->
</div>

@includeIf('common.footer') 