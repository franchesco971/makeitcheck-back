import * as React from 'react';
import User from '../../models/user';

interface HeaderProps {
    user: User
    currentUser: User | null
    paramId: number
    clicked: boolean
    setClicked: React.Dispatch<React.SetStateAction<boolean>>
    updateUser: () => void
}
 
const Header: React.FunctionComponent<HeaderProps> = ({user, currentUser, paramId, clicked, setClicked, updateUser}) => {
    return (  
        <div className="row">
            <div className="col-md-4">
                <div className="profile-img">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS52y5aInsxSm31CvHOFHWujqUx_wWTS9iM6s7BAm21oEN_RiGoog" alt="" />
                    <div className="file btn btn-lg btn-primary">
                        Change Photo
                        <input type="file" name="file" />
                    </div>
                </div>
            </div>
            <div className="col-md-6">
                <div className="profile-head">
                    <h5>
                        {user.lastName} {user.firstName}
                    </h5>
                    {user.job && 
                        <h6>{user.job.label}</h6>
                    }
                    <p className="proile-rating">RANKINGS : <span>8/10</span></p>
                    <ul className="nav nav-tabs" id="myTab" role="tablist">
                        <li className="nav-item">
                            <a className="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">About</a>
                        </li>
                        <li className="nav-item">
                            <a className="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Timeline</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div className="col-md-2">
                {currentUser && paramId == currentUser.id
                    ? 
                    <>                                
                        {clicked 
                        ?
                        <>
                            <div><button type="button" onClick={() => { setClicked(!clicked) }}>Annuler</button></div>
                            <div><button type="button" onClick={() => { updateUser() }}>Sauvegarder</button></div>                   
                        </> 
                        : <>
                            {user.job && <a onClick={() => { setClicked(!clicked) }} className="profile-edit-btn">Editer mon profil</a>}
                        </>
                        }
                        
                    </>
                    : <input type="submit" className="profile-edit-btn" name="btnAddMore" value="Demander" />
                }
            </div>
        </div>
    );
}
 
export default Header;