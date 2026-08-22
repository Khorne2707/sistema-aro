import {
    Passkeys,
    NotSupportedError,
    UserCancelledError,
    PasskeyExistsError,
    InvalidDomainError,
} from '@laravel/passkeys';

window.Passkeys = Passkeys;
window.PasskeyErrors = { NotSupportedError, UserCancelledError, PasskeyExistsError, InvalidDomainError };
