<!-- ======= Top Navbar ======= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand ps-3" href="<?= base_url('/') ?>">Our Team</a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav"
                aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav links -->
        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#showcase">Meet the Team</a></li>
                <li class="nav-item"><a class="nav-link" href="#team">The Team</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="membersDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">Members</a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="membersDropdown">
                        <li><a class="dropdown-item" href="#katrina">Katrina Joyce Ignacio</a></li>
                        <li><a class="dropdown-item" href="#janon">Janon Timothy Dizon</a></li>
                        <li><a class="dropdown-item" href="#mark">Mark Benedict Selda</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>

    </div>
</nav>