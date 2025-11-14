<li class="nav-item mx-1">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-sign-out-alt me-1"></i> Salir
                                </button>
                            </form>
                        </li>